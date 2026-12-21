@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">Branch</h1>
            </div>
            <div>
                @if(isUserPermitted('financial-year-list', 'add'))
                    <a href="{{route('branch.add')}}" style="display: flex;font-size: 20px;text-decoration: none !important;padding: 15px;">
                        <i class="material-icons">add</i> 
                        Add
                    </a>
                @endif
            </div>
        </div>
        <!-- Simple DataTables example-->
        <table id="branchTable">
            <thead>
                <tr>
                    <th>Branch Name</th>
                    <!-- <th>Company Name</th> -->
                    <th>Email</th>
                    <!--<th>Logo</th>-->
                    <th>Contact Person Name</th>
                    <th>Contact Number</th>
                    <th>Currency</th>
                    <th>Created</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>{{$row->name}}</td>
                            <!-- <td>{{$row->email}}</td> -->
                            <td>{{$row->email}}</td>
                            <td>
                                @if(strtolower($row->person_title) != "other")
                                    {{$row->person_title}} 
                                @endif
                                {{$row->person_first_name}} {{$row->person_middle_name}} {{$row->person_last_name}}
                            </td>
                            <!--<td>-->
                            <!--    @if($row->logo)-->
                            <!--        <img src="{{url('')}}/uploads/user_images/thumb/{{$row->logo}}" style="width:50px;">-->
                            <!--    @else -->

                            <!--    @endif-->
                            <!--</td>-->
                            <td>{{$row->contact}}</td>
                            <td>{{$row->currency_name}} ({{$row->currency_symbol}})</td>
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('branch.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                @if(isUserPermitted('branch-list', 'edit'))
                                    <a href="{{route('branch.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @endif
                                <a href="{{route('branch.view',['id'=>$row->id])}}" class="btn btn-success btn-sm mr-1"><i class="material-icons">visibility</i></a>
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
        
        window.addEventListener('DOMContentLoaded', event => {

            const branchTable = document.getElementById('branchTable');
            if (branchTable) {
                new simpleDatatables.DataTable(branchTable);
            }

            
        });
    </script>
@endsection