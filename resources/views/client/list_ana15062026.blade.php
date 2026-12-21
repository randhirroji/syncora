@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">Client</h1>
            </div>
            <div>
                @if(isUserPermitted('client-list', 'add'))
                    <a href="{{route('client.add')}}" class="add_btn_custom">
                        <i class="material-icons">add</i> 
                        Add
                    </a>
                @endif
            </div>
        </div>
        <!-- Simple DataTables example-->
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>Qrcode</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>OTP</th>
                    <!-- <th>OTP</th> -->
                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>
                                <img src="{{ asset('uploads/client_qrcode/'.$row->qrcode_name) }}" style="width:50px;"> 
                            </td>
                            <td>
                                @if(strtolower($row->title) != "other")
                                    {{$row->title}} 
                                @endif
                                {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                            </td>
                            <td>{{$row->username}}</td>
                            <td>{{$row->email}}</td>
                            <td>{{$row->qrcode_password}}</td>
                            <!-- <td>{{$row->qrcode_password_date}}</td> -->
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('client.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                @if(isUserPermitted('client-list', 'edit'))
                                    <a href="{{route('client.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @endif
                                
                                <a href="{{route('client.change_password',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1" onclick="return confirm('Are you sure?');">
                                    <i class="material-icons">change_circle</i>
                                </a>
                                <a href="{{route('client.download',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1">
                                    <i class="material-icons">download</i>
                                </a>
                                <a href="{{route('client_details',$row->id)}}" class="btn btn-primary btn-sm mr-1" target="_blank">
                                    <i class="material-icons">link</i>
                                </a>
                                
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">

        function formValidation(){
            isReturn = true;
            var password = document.getElementById('password').value;
            var confirm_password = document.getElementById('confirm_password').value;

            if(password){
                document.getElementById('password').classList.remove('dangerBoader');
            }else{
                document.getElementById('password').classList.add('dangerBoader');
                isReturn = false;
            }

            if(confirm_password){
                document.getElementById('confirm_password').classList.remove('dangerBoader');
            }else{
                document.getElementById('confirm_password').classList.add('dangerBoader');
                isReturn = false;
            }

            if(password != confirm_password){
                document.getElementById('confirm_password').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function openChangePassword(id){
            document.getElementById('password').classList.remove('dangerBoader');
            document.getElementById('confirm_password').classList.remove('dangerBoader');
            
            document.getElementById('id').value = id
            document.getElementById('confirm_password').value = "";
            document.getElementById('password').value = "";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }
    </script>
@endsection