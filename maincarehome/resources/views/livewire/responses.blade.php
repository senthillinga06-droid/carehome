<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                     <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Responses</h3>
                        </div><!-- .nk-block-head-content --><br/>
                    <div class="nk-block-between">
                        <div class="nk-block-head-content d-flex">
                            <select wire:model.live="service" style="width:25%">
                        <option value="0" selected disabled>Select a Service Place</option>
                        <option value="Bridge House Residential Care Home | Topping Fold Road, Bury, Lancashire BL9 7NQ">
                        Bridge House Residential Care Home |
                        Topping Fold Road, Bury, Lancashire BL9 7NQ
                        </option>
                        <option value="The Villa | Park Avenue, The Maddocks, Madeley, Telford, Shropshire TF7 5AE">
                        The Villa |
                        Park Avenue, The Maddocks, Madeley, Telford, Shropshire TF7 5AE
                        </option>
                        <option value="Ash Cottage | 26-28 Crow Woods, Edenfield, Bury, Lancashire BL0 0HY">
                        Ash Cottage |
                        26-28 Crow Woods, Edenfield, Bury, Lancashire BL0 0HY
                        </option>
                        <option value="Ellerslie Court | 38 Westcliffe Road, Southport, Merseyside PR8 2BT">
                        Ellerslie Court | 
                        38 Westcliffe Road, Southport, Merseyside PR8 2BT
                        </option>
                        <option value="Bridge House Residential Care Home | Topping Fold Road, Bury, Lancashire BL9 7NQ">
                        Bridge House Residential Care Home |
                        Topping Fold Road, Bury, Lancashire BL9 7NQ
                        </option>
                        <option value="Orchid Woodlands | 22 Woodlands Drive, Atherton, Manchester M46 9HH">
                        Orchid Woodlands | 
                        22 Woodlands Drive, Atherton, Manchester M46 9HH</option>
                        <option value="Parkhill Nursing Home | 319 Huddersfield Road, Millbrook, Stalybridge SK15 3EP">
                        Parkhill Nursing Home |
                        319 Huddersfield Road, Millbrook, Stalybridge SK15 3EP
                        </option>
                        <option value="Marmaduke Street Care Home | 13 Marmaduke Street, Liverpool L7 1PA">
                            Marmaduke Street Care Home |<br />
                            13 Marmaduke Street, Liverpool L7 1PA
                        </option>
                        <option value="Glenarie Manor Nursing Home | 15 Aigburth Drive, Sefton Park, Liverpool L17 4JG">Glenarie Manor Nursing Home |
                            15 Aigburth Drive, Sefton Park, Liverpool L17 4JG\
                        </option>
                        <option value="Cressington Court Care Home | Beechwood Road, Cressington, Liverpool L19 0QL">
                            Cressington Court Care Home |
                            Beechwood Road, Cressington, Liverpool L19 0QL
                        </option>
                        <option value="Finch Manor | Finch Lea Drive, Dovecot, Liverpool L14 9QN">
                            Finch Manor |
                            Finch Lea Drive, Dovecot, Liverpool L14 9QN
                        </option>
                        <option value="Dunollie Residential & Nursing Home | 31 Filey Road, Scarborough, North Yorkshire YO11 2TP">
                            Dunollie Residential & Nursing Home |
                            31 Filey Road, Scarborough, North Yorkshire YO11 2TP</option>
                        <option value="Croxteth Park Care Home | Altcross Road, Moss Way, Liverpool L11 0BS">Croxteth Park Care Home |
                            Altcross Road, Moss Way, Liverpool L11 0BS</option>
                        <option value="Brandon Lodge Care Home | Commercial Street, Brandon, Durham DH7 8PH">
                            Brandon Lodge Care Home |
                            Commercial Street, Brandon, Durham DH7 8PH</option>
                        <option value="Brookfield Care Home | High Street, Lazenby, Middlesbrough TS6 8DX">Brookfield Care Home |
                            High Street, Lazenby, Middlesbrough TS6 8DX</option>
                        <option value="The White House Care Home | 76a Darlington Road, Hartburn, Stockton-on-Tees TS18 5ET">
                            The White House Care Home |
                            76a Darlington Road, Hartburn, Stockton-on-Tees TS18 5ET</option>
                        <option value="Castle Dene | Wilton Village, Wilton Lane, Redcar TS10 4QY">
                            Castle Dene
                            Wilton Village, Wilton Lane, Redcar TS10 4QY
                        </option>
                        <option value="Brandon Lodge Care Home | Commercial Street, Brandon, Durham DH7 8PH">Brandon Lodge Care Home |
                            Commercial Street, Brandon, Durham DH7 8PH</option>
                    </select> 
                            <button  wire:click="change('')" class="btn {{($resp_type == '') ? 'btn-primary' : 'btn-light'}} mx-1">All</button>
                            <button  wire:click="change('staff')" class="btn {{($resp_type == 'staff') ? 'btn-primary' : 'btn-light'}} mx-1">Staff Survey</button>
                            <button wire:click="change('relative')" class="btn {{($resp_type == 'relative') ? 'btn-primary' : 'btn-light'}} mx-1">Relative Survey</button>
                            <button wire:click="change('user')" class="btn  {{($resp_type == 'user') ? 'btn-primary' : 'btn-light'}} mx-1">Service User Survey</button>
                            <div class="toggle-wrap nk-block-tools-toggle">
                                <a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="more-options"><em class="icon ni ni-more-v"></em></a>
                                <div class="toggle-expand-content" data-content="more-options">
                                    <ul class="nk-block-tools g-3">
                                        <li>
                                            <div class="form-control-wrap">
                                                <div class="form-icon form-icon-right">
                                                    <em class="icon ni ni-search"></em>
                                                </div>
                                                <input wire:model.live="query" type="text" class="form-control" id="default-04" placeholder="Search by name">
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div><!-- .nk-block-head-content -->
                    </div><!-- .nk-block-between -->
                </div><!-- .nk-block-head -->
                <div class="nk-block">
                    <div class="nk-tb-list is-separate mb-3">
                        <div class="nk-tb-item nk-tb-head">
                            
                            <div class="nk-tb-col"><span class="sub-text">User</span></div>
                            @if($resp_type == 'staff')
                            <div class="nk-tb-col tb-col-mb"><span class="sub-text">Job Role</span></div>
                            @endif
                            <div class="nk-tb-col tb-col-md"><span class="sub-text">Phone</span></div>
                            @if($resp_type == 'staff')
                            <div class="nk-tb-col tb-col-lg"><span class="sub-text">Department</span></div>
                            @endif
                            <div class="nk-tb-col tb-col-lg"><span class="sub-text">Service</span></div>
                            <div class="nk-tb-col tb-col-md"><span class="sub-text">Submitted On</span></div>
                            <div class="nk-tb-col nk-tb-col-tools"><span class="sub-text">Action</span></div>
                        </div><!-- .nk-tb-item -->
                        @forelse($responses as $res)
                        <div class="nk-tb-item">
                            
                            <div class="nk-tb-col">
                                <a href="{{url('response/'.$res->id)}}">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>AB</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">{{$res->full_name}} <span class="dot dot-success d-md-none ms-1"></span></span>
                                            <span>{{$res->email}}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @if($resp_type == 'staff')
                            <div class="nk-tb-col tb-col-mb">
                                <span class="tb-amount">{{$res->job_role}}</span>
                            </div>
                            @endif
                            <div class="nk-tb-col tb-col-md">
                                <span>{{$res->tel}}</span>
                            </div>
                            @if($resp_type == 'staff')
                            <div class="nk-tb-col tb-col-lg">
                                <span>{{$res->department}}</span>
                            </div>
                            @endif
                             <div class="nk-tb-col tb-col-md">
                                <span>{{$res->service}}</span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>{{$res->created_at}}</span>
                            </div>
                           
                            <div class="nk-tb-col nk-tb-col-tools">
                                <ul class="nk-tb-actions gx-1">
                                    <li class="">
                                        <a href="{{url('response/'.$res->id)}}" class="btn btn-trigger btn-icon" data-bs-toggle="tooltip" data-bs-placement="top" title="View Response">
                                            <em class="icon ni ni-eye-fill"></em>
                                        </a>
                                    </li>
                                    <li class="" wire:click="deleteResponse({{$res->id}})" wire:confirm="Do you want to delete this response?">
                                        <a href="#" class="btn btn-trigger btn-icon" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete">
                                            <em class="icon ni ni-trash-fill"></em>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div><!-- .nk-tb-item -->
                        @empty
                        <div class="nk-tb-item">
                            <div class="nk-tb-col tb-col-mb">
                                <span class="tb-amount"><h3>No Responses Found or Matched</h3></span>
                            </div>
                        </div>
                        @endforelse
                    </div><!-- .nk-tb-list -->
                    {{ $responses->links('pagination::bootstrap-4') }}
                    @if(count($responses) > 25)
                    <div class="card">
                        <div class="card-inner">
                            <div class="nk-block-between-md g-3">
                                <div class="g">
                                    <ul class="pagination justify-content-center justify-content-md-start">
                                        <li class="page-item"><a class="page-link" href="#"><em class="icon ni ni-chevrons-left"></em></a></li>
                                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><span class="page-link"><em class="icon ni ni-more-h"></em></span></li>
                                        <li class="page-item"><a class="page-link" href="#">6</a></li>
                                        <li class="page-item"><a class="page-link" href="#">7</a></li>
                                        <li class="page-item"><a class="page-link" href="#"><em class="icon ni ni-chevrons-right"></em></a></li>
                                    </ul><!-- .pagination -->
                                </div>
                                <div class="g">
                                    <div class="pagination-goto d-flex justify-content-center justify-content-md-start gx-3">
                                        <div>Page</div>
                                      
                                        <div>10 OF 102</div>
                                    </div>
                                </div><!-- .pagination-goto -->
                            </div><!-- .nk-block-between -->
                        </div>
                    </div>
                    @endif
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>