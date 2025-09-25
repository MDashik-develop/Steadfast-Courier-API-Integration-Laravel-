<?php



    public function bulk_courier($slug, Request $request)
    {
        if (!$request->has('order_ids') || !is_array($request->order_ids)) {
            return response()->json(['status' => 'failed', 'message' => 'No orders selected.']);
        }

        $courier_info = Courierapi::where(['status' => 1, 'type' => $slug])->first();
        if (!$courier_info) {
            return response()->json(['status' => 'failed', 'message' => 'Courier API not configured.']);
        }

        $orders = Order::with('shipping')->whereIn('id', $request->order_ids)->get();
        if ($orders->isEmpty()) {
            return response()->json(['status' => 'failed', 'message' => 'No valid orders found.']);
        }

        $data_array = [];
        foreach ($orders as $order) {
            if ($order->shipping && $order->shipping->phone) {
                $clean_phone = preg_replace('/[^0-9]/', '', $order->shipping->phone);
                $recipient_phone = substr($clean_phone, -11);

                if (strlen($recipient_phone) == 11) {
                    $data_array[] = [
                        'invoice' => $order->invoice_id,
                        'recipient_name' => $order->shipping->name ?? 'N/A',
                        'recipient_address' => $order->shipping->address ?? 'N/A',
                        'recipient_phone' => $recipient_phone,
                        'cod_amount' => (float) $order->amount,
                        'note' => $order->note ?? '',
                    ];
                }
            }
        }

        if (empty($data_array)) {
            return response()->json(['status' => 'failed', 'message' => 'Selected orders have invalid phone numbers or missing shipping info.']);
        }

        try {
            $json_encoded_data = json_encode($data_array);
            $api_url = $courier_info->url; // https://portal.packzy.com/api/v1/create_order/bulk-order
            $api_key = $courier_info->api_key; // 'xxxxxxx-api key-xxxxxxx' 
            $secret_key = $courier_info->secret_key; // 'xxxxxxx-secret key-xxxxxxx'

            $response = Http::withHeaders([
                'Api-Key' => $api_key,
                'Secret-Key' => $secret_key,
                'Content-Type' => 'application/json',
            ])->post($api_url, ['data' => $json_encoded_data]);

            $responseData = $response->json();

            if (!$response->successful() || !is_array($responseData)) {
                Log::error('Steadfast API Failed Response:', ['body' => $response->body()]);
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Courier API returned an error.',
                    'raw' => $response->body()
                ]);
            }

            // Steadfast তাদের রেসপন্স একটি data কী-এর মধ্যে র‍্যাপ করে পাঠায়
            $results_data = $responseData['data'] ?? [];
            $successful_orders = 0;

            // *** if you want to order status change in database : Start ***
               foreach ($results_data as $item) {
                  if (isset($item['status']) && $item['status'] === 'success') {
                     $order = Order::where('invoice_id', $item['invoice'])->first();
                     if ($order) {
                           // $order->order_status = 4;
                           $order->order_status = 8;
                           $order->save();
                           $successful_orders++;
                     }
                  }
               }
            // *** if you want to order status change in database : End ***
            

            return response()->json([
                'status' => $successful_orders > 0 ? 'success' : 'failed',
                'message' => "$successful_orders out of " . count($data_array) . " orders placed successfully.",
                'results' => $responseData,
            ]);

        } catch (\Exception $e) {
            Log::error('Steadfast API Exception:', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'failed', 'message' => 'API request failed: ' . $e->getMessage()]);
        }
    }