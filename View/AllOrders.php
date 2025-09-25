<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <!-- meta csrf -->
   <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- must importent -->
   <title>Document</title>
</head>

<body>

   <div class="container-fluid">

      <div class="row order_page">
         <div class="col-12">
            <div class="card">
               <div class="card-body">
                  <div class="row">
                     <div class="col-sm-8">
                        <ul class="action2-btn">
                           @if($steadfast)
                           <li class="">
                              <a href="javascript:void(0)" data-url="{{ route('admin.bulk_courier', 'steadfast') }}"
                                 class="btn rounded-pill btn-warning multi_order_courier"><i class="fe-truck"></i>
                                 Steadfirst</a>
                           </li>
                           @endif
                           <li class=""><a data-bs-toggle="modal" data-bs-target="#pathao"
                                 class="btn rounded-pill btn-info"><i class="fe-truck"></i> pathao</a></li>

                        </ul>
                     </div>
                     <div class="col-sm-4">
                        <form class="custom_form">
                           <div class="form-group">
                              <input type="text" name="keyword" placeholder="Search">
                              <button class="btn  rounded-pill btn-info">Search</button>
                           </div>
                        </form>
                     </div>
                  </div>
                  <div class="table-responsive ">
                     <table id="datatable-buttons" class="table table-striped   w-100">
                        <thead>
                           <tr>
                              <th style="width:2%">
                                 <div class="form-check"><label class="form-check-label"><input type="checkbox"
                                          class="form-check-input checkall" value=""></label>
                              <th style="width:2%">SL</th>
                  </div>
                  </th>
                  <th style="width:8%">Invoice</th>
                  <th style="width:10%">Name</th>
                  <th style="width:10%">Phone</th>
                  <th style="width:10%">Amount</th>
                  <th style="width:10%">Status</th>
                  </tr>
                  </thead>


                  <tbody>
                     @foreach($show_data as $key => $value)
                     <tr>
                        <td><input type="checkbox" class="checkbox" value="{{$value->id}}"></td>
                        <td>{{$loop->iteration}}</td>
                       
                        <td>{{$value->invoice_id}}</td>
                        <td><strong>{{$value->shipping ? $value->shipping->name : ''}}</strong>
                           <p>{{$value->shipping ? $value->shipping->address : ''}}</p>
                        </td>
                        <td>{{$value->shipping ? $value->shipping->phone : ''}}</td>
                        <td>৳{{$value->amount}}</td>
                        <td>{{$value->status ? $value->status->name : ''}}</td>

                     </tr>
                     @endforeach
                  </tbody>
                  </table>
               </div>
               <div class="custom-paginate">
                  {{$show_data->links('pagination::bootstrap-4')}}
               </div>
            </div> <!-- end card body-->

         </div> <!-- end card -->
      </div><!-- end col-->
   </div>
   </div>


   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script>

      // multiple courier
      $(document).ready(function () {
         $.ajaxSetup({
            headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
         });

         $(document).on('click', '.multi_order_courier', function (e) {
            e.preventDefault();

            var url = $(this).data('url');
            var order_ids = $('input.checkbox:checked').map(function () {
               return $(this).val();
            }).get();

            if (order_ids.length === 0) {
               toastr.error('Please Select An Order First !');
               return;
            }

            $.ajax({
               type: 'POST',
               url: url,
               data: { order_ids: order_ids },
               success: function (res) {
                  if (res.status === 'success') {
                     toastr.success(res.message);
                     window.location.reload();
                  } else {
                     toastr.error(res.message);
                     console.log(res); // debug help
                  }
               },
               error: function (xhr) {
                  toastr.error("Error " + xhr.status + ": " + xhr.statusText);
                  console.log(xhr.responseText);
               }
            });
         });
      });


   </script>
</body>

</html>