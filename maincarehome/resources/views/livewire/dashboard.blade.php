<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-head py-3 row">
                <div class="col-6">
                <button wire:click="change('staff')" class="btn {{($q_type == 'staff') ? 'btn-primary' : 'btn-light'}}">Staff Survey</button>
                <button wire:click="change('relative')" class="btn {{($q_type == 'relative') ? 'btn-primary' : 'btn-light'}}">Relative Survey</button>
                <button wire:click="change('user')" class="btn  {{($q_type == 'user') ? 'btn-primary' : 'btn-light'}}">Service User Survey</button>
                
                </div>
                <div class="col-2">
                    <h6>( {{$sum}} Responses )</h6>
                </div>
                <div class="col-4">
                   <select wire:model.live="service" style="width:60%">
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
                </div>
            </div>
            <div class="nk-content-body">
                <div class="nk-block">
                    @if($q_type == 'staff')
                    <div class="nk-tb-list is-separate mb-3">
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>1</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">	I feel I have the training and resources to do my job well. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q3_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q3_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q3_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q3_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q3_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>2</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I am confident in my ability to provide safe and compassionate care.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q4_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q4_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q4_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q4_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b> {{$q4_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>3</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation prioritises patient/service user safety.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q5_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br> <b>{{$q5_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q5_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q5_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br> <b>{{$q5_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>4</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Our safety protocols and procedures are clear, up-to-date, and regularly reviewed.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q6_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q6_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q6_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q6_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q6_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>5</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Communication between teams and departments is effective. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q7_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q7_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q7_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b> {{$q7_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q7_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>6</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel supported to learn and develop in my role. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q8_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q8_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q8_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q8_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q8_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>7</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I am encouraged to share ideas and contribute to improvements. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q9_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q9_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q9_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q9_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q9_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>8</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation actively seeks and uses feedback to improve care. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q10_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q10_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q10_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q10_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q10_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>9</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel valued and respected as a member of staff. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q11_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q11_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q11_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q11_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q11_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>10</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel comfortable speaking up if I have concerns about patient safety or quality of care. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q12_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q12_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q12_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q12_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q12_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>11</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My colleagues demonstrate kindness and compassion in their interactions with service users. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q13_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q13_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q13_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q13_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q13_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>12</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation prioritises the emotional well-being of those in our care. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q14_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q14_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q14_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q14_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q14_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>13</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">	I am involved in decisions that affect my work and the care we provide. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q15_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q15_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q15_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q15_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q15_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>14</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation listens to and acts upon staff feedback. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q16_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q16_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q16_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q16_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q16_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>15</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation actively seeks and values <br/>feedback from service users about their care experiences. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q17_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q17_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q17_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q17_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q17_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>16</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Our care plans are adaptable and responsive to the changing needs of service users. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q18_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q18_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q18_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q18_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q18_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>17</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel that leaders in the organisation are competent and effective. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q19_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q19_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q19_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q19_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q19_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>18</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation's values are clear and guide our work. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>

                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q20_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q20_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q21_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q20_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q20_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>19</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel that the leaders in our organisation lead by example,<br/> demonstrating the values they expect from staff. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q21_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q21_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q21_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q21_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q21_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="html/ecommerce/customer-details.html">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>20</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I am confident that the organisation is well-managed and sustainable. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q22_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q22_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q22_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q22_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q22_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>21</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">How often do you receive feedback on your performance? <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Regularly <br><b>{{$q28_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Occasionally <br><b> {{$q28_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Rarely <br><b>{{$q28_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Never <br><b>{{$q28_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>22</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">How would you rate your overall job satisfaction? <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Excellent <br><b>{{$q29_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Good <br><b> {{$q29_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Not Very <br><b>{{$q29_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Not at all <br><b>{{$q29_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>23</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Do you feel that staff from diverse backgrounds are represented and valued in the organisation? <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Definitely <br><b>{{$q30_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Mostly <br><b> {{$q30_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Not really <br><b>{{$q30_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Not at all <br><b>{{$q30_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>24</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">To what extent do you feel that the organisation is committed to continuous improvement? <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Very Much <br><b>{{$q31_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Somewhat <br><b> {{$q31_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Not Very <br><b>{{$q31_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Not at all <br><b>{{$q31_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>25</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I am supported by management on my well being. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Regularly <br><b>{{$q36_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Occasionally <br><b> {{$q36_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Rarely <br><b>{{$q36_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Never <br><b>{{$q36_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                        </div><!-- .nk-tb-item -->
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>26</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Management makes me feel part of a team. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Regularly <br><b>{{$q37_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Occasionally <br><b> {{$q37_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Rarely <br><b>{{$q37_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Never <br><b>{{$q37_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                        </div><!-- .nk-tb-item -->
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>27</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I am supported by management on my well being. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Regularly <br><b>{{$q38_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Occasionally <br><b> {{$q38_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Rarely <br><b>{{$q38_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Never <br><b>{{$q38_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                        </div><!-- .nk-tb-item -->
                        
                    </div><!-- .nk-tb-list -->
                    @elseif($q_type == 'relative')
                    <div class="nk-tb-list is-separate mb-3">
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>1</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel my relative is safe and protected in this care setting.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q3_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q3_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q3_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q3_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q3_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>2</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The staff seem knowledgeable and follow safety procedures.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q4_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q4_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q4_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q4_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b> {{$q4_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>3</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I know how to raise concerns if I have any about my relative's safety.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q5_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br> <b>{{$q5_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q5_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q5_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br> <b>{{$q5_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>4</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The environment appears clean, well-maintained, and safe for my relative.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q6_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q6_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q6_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q6_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q6_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>5</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My relative's care plan seems to address their specific needs. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q7_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q7_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q7_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b> {{$q7_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q7_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>6</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The care my relative receives is based on the best available information and treatments. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q8_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q8_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q8_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q8_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q8_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>7</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Staff communicate effectively with me about my relative's care. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q9_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q9_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q9_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q9_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q9_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>8</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I believe my relative's care is regularly reviewed and adjusted as needed. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q10_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q10_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q10_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q10_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q10_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>9</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Staff treat my relative with kindness, compassion, and dignity. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q11_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q11_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q11_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q11_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q11_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>10</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My relative's wishes and preferences are respected. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q12_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q12_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q12_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q12_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q12_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>11</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Staff respond promptly and effectively to my relative's needs. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q13_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q13_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q13_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q13_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q13_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>12</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation fosters a culture of empathy and understanding towards my relative. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q14_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q14_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q14_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q14_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q14_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>13</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">	My relative's care plan focuses on their individual goals and priorities. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q15_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q15_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q15_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q15_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q15_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>14</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel listened to when I raise concerns about my relative's care. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q16_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q16_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q16_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q16_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q16_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>15</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My relative's needs are met in a timely and effective manner. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q17_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q17_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q17_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q17_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q17_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>16</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation is open to feedback and makes changes based on my input.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q18_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q18_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q18_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q18_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q18_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>17</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation seems well-run and focused on providing quality care. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q19_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q19_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q19_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q19_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q19_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>18</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel comfortable raising concerns with the organisation's leadership. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>

                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q20_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q20_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q21_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q20_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q20_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>19</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The organisation values feedback from relatives and makes improvements based on it. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q21_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q21_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q21_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q21_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q21_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="html/ecommerce/customer-details.html">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>20</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Leaders in the organisation demonstrate strong communication and decision-making skills. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q22_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q22_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q22_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q22_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q22_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>21</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Overall, I am satisfied with the quality of care/services provided to my relative.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q28_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q28_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q28_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q28_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>22</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I would recommend this organisation to others. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q29_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q29_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q29_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q29_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>23</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel that my relative's needs are met by this organisation. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q30_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q30_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q30_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q30_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>24</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel confident in the organisation's ability to provide safe and effective care. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q31_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q31_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q31_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q31_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>25</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My relative's room is person centred. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q36_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q36_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q36_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q36_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>26</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My relative is part of the menu planning.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q37_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q37_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q37_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q37_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>27</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My relative has the opportunity to make a choice.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q38_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q38_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q38_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q38_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        
                    </div><!-- .nk-tb-list -->
                    
                    @elseif($q_type == 'user')
                    <div class="nk-tb-list is-separate mb-3">
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>1</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead"> 	I feel safe and well-cared for here.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q3_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q3_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q3_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q3_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q3_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>2</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The people looking after me know what to do to keep me safe.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q4_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q4_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q4_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q4_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b> {{$q4_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>3</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I know who to talk to if I have any worries or concerns.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q5_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br> <b>{{$q5_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q5_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q5_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br> <b>{{$q5_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>4</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My environment feels clean, tidy, and safe.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q6_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q6_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q6_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q6_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q6_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>5</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My care and support plan helps me meet my goals. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q7_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q7_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q7_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b> {{$q7_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q7_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>6</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The staff use the best information and treatments to help me. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q8_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q8_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q8_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q8_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q8_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>7</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">The people caring for me work well together as a team. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q9_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q9_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q9_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q9_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q9_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>8</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My health and well-being have improved since receiving care here. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q10_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q10_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure<br><b>{{$q10_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q10_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q10_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>9</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Staff treat me with kindness and respect. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q11_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q11_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q11_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q11_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q11_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>10</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel listened to, and my opinions are valued. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q12_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q12_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q12_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q12_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q12_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>11</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Staff respond quickly when I need assistance. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q13_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q13_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q13_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q13_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q13_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>12</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Staff make me feel comfortable and cared for. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q14_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q14_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q14_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q14_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q14_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>13</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">	My care/support plan focuses on what's important to me. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q15_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q15_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q15_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q15_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q15_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>14</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel involved in decisions about my care and health. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree<br><b>{{$q16_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q16_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q16_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q16_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q16_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>15</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Staff make sure I get the care and support I need, when I need it. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q17_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b>{{$q17_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q17_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q17_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q17_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>16</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Staff are open to my feedback and suggestions. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q18_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree<br><b>{{$q18_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q18_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree<br><b>{{$q18_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree<br><b>{{$q18_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>17</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I believe the organisation is committed to providing good care and support. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q19_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q19_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q19_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q19_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q19_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>18</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel comfortable raising concerns or complaints. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>

                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q20_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q20_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q21_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q20_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q20_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>19</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I see positive changes and improvements in the care and support I receive.<span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q21_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q21_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q21_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q21_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q21_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                <a href="html/ecommerce/customer-details.html">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>20</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Staff seem happy and well-supported in their roles. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Strongly Agree <br><b>{{$q22_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Agree <br><b> {{$q22_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Unsure <br><b>{{$q22_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>Disagree <br><b>{{$q22_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Strongly Disagree <br><b>{{$q22_5}}</b></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>21</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">Overall, I am satisfied with the quality of care/services provided to me. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q28_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q28_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q28_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q28_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>22</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I would recommend this organisation to others. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q29_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q29_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q29_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q29_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span></span>
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>23</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel that my needs are met by this organisation. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q30_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q30_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q30_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q30_4}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>24</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel confident in the organisation's ability to provide safe and effective care. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q31_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q31_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q31_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q31_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>25</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I feel I can contribute to meetings. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q36_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q36_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q36_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q36_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>26</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I have choices in activities. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q37_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q37_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q37_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q37_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        
                        <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>27</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">I can wake up and go to bed when I choose too. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q38_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q38_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q38_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q38_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                        
                         <div class="nk-tb-item">      
                            <div class="nk-tb-col">
                                    <div class="user-card">
                                        <div class="user-avatar bg-primary">
                                            <span>28</span>
                                        </div>
                                        <div class="user-info">
                                            <span class="tb-lead">My family can visit me anytime. <span class="dot dot-success d-md-none ms-1"></span></span>
                                        </div>
                                    </div>
                            </div>
                            <div class="nk-tb-col tb-col-mb">
                                <span>Agree <br><b>{{$q39_1}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-md">
                                <span>Unsure <br><b> {{$q39_2}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span class="text-center">Disagree <br><b>{{$q39_3}}</b></span>
                            </div>
                            <div class="nk-tb-col tb-col-lg">
                                <span>N/A <br><b>{{$q39_4}}</b></span>
                            </div>

                            <div class="nk-tb-col tb-col-md">
                                
                            </div>
                    
                        </div><!-- .nk-tb-item -->
                    </div><!-- .nk-tb-list -->
                    @endif
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>
