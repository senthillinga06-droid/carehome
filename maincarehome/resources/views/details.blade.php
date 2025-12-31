@extends('layout')
@section('title','Response Details')
@section('content')
<!-- content @s -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between g-3">

                        <div class="nk-block-head-content">
                            <a href="{{url('/responses')}}" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>Back</span></a>
                            <a href="{{url('/responses')}}" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
                        </div>
                    </div>
                </div><!-- .nk-block-head -->
                <div class="nk-block">
                    <div class="card">
                        <div class="card-aside-wrap">
                            <div class="card-content">

                                <div class="card-inner">
                                    <div class="nk-block">
                                        <div class="nk-block-head">
                                            <h5 class="title">Personal Information</h5>
                                        </div><!-- .nk-block-head -->
                                        <div class="profile-ud-list">
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Type</span>
                                                    <span class="profile-ud-value">{{$response->type}}</span>
                                                </div>
                                            </div>
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Full Name</span>
                                                    <span class="profile-ud-value">{{$response->full_name}}</span>
                                                </div>
                                            </div>
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Email Address</span>
                                                    <span class="profile-ud-value">{{$response->email}}</span>
                                                </div>
                                            </div>
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Mobile Number</span>
                                                    <span class="profile-ud-value">{{$response->tel}}</span>
                                                </div>
                                            </div>
                                            @if($response->type == 'staff')
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Department</span>
                                                    <span class="profile-ud-value">{{$response->department}}</span>
                                                </div>
                                            </div>
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Job Role</span>
                                                    <span class="profile-ud-value">{{$response->job_role}}</span>
                                                </div>
                                            </div>
                                            @endif
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Service</span>
                                                    <span class="profile-ud-value">{{$response->Q1}}</span>
                                                </div>
                                            </div>
                                            <div class="profile-ud-item">
                                                <div class="profile-ud wider">
                                                    <span class="profile-ud-label">Date of Submission</span>
                                                    <span class="profile-ud-value">{{$response->created_at}}</span>
                                                </div>
                                            </div>
                                        </div><!-- .profile-ud-list -->
                                    </div><!-- .nk-block -->
                                    <div class="nk-divider divider md"></div>
                                    <div class="nk-block">
                                        <div class="nk-block-head nk-block-head-line">
                                            <h5 class="title">Servay Responses</h5>
                                        </div><!-- .nk-block-head -->
                                        <table cellpadding="10" style="width:100%" class="table-striped">
                                            <tr class="bg-dark text-light text-center border">
                                                <th class="border"> Question</th>
                                                <th class="border">Answer</th>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I feel I have the training and resources to do my job well.
                                                    @elseif($response->type == 'relative')
                                                    I feel my relative is safe and protected in this care setting.
                                                    @elseif($response->type == 'user')
                                                    I feel safe and well-cared for here.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q3}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I am confident in my ability to provide safe and compassionate care.
                                                    @elseif($response->type == 'relative')
                                                    The staff seem knowledgeable and follow safety procedures.
                                                    @elseif($response->type == 'user')
                                                    The people looking after me know what to do to keep me safe.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q4}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    The organisation prioritises patient/service user safety.
                                                    @elseif($response->type == 'relative')
                                                    I know how to raise concerns if I have any about my relative's safety.
                                                    @elseif($response->type == 'user')
                                                    I know who to talk to if I have any worries or concerns.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q5}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Our safety protocols and procedures are clear, up-to-date, and regularly reviewed.
                                                    @elseif($response->type == 'relative')
                                                    The environment appears clean, well-maintained, and safe for my relative.
                                                    @elseif($response->type == 'user')
                                                    My environment feels clean, tidy, and safe.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q6}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Communication between teams and departments is effective.
                                                    @elseif($response->type == 'relative')
                                                    My relative's care plan seems to address their specific needs.
                                                    @elseif($response->type == 'user')
                                                    My care and support plan helps me meet my goals.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q7}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I feel supported to learn and develop in my role.
                                                    @elseif($response->type == 'relative')
                                                    The care my relative receives is based on the best available information and treatments.
                                                    @elseif($response->type == 'user')
                                                    The staff use the best information and treatments to help me.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q8}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I am encouraged to share ideas and contribute to improvements.
                                                    @elseif($response->type == 'relative')
                                                    Staff communicate effectively with me about my relative's care.
                                                    @elseif($response->type == 'user')
                                                    The people caring for me work well together as a team.
                                                    @endif
                                                    </td>
                                                <td class="border">
                                                    {{$response->Q9}}
                                                    </td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    The organisation actively seeks and uses feedback to improve care.
                                                    @elseif($response->type == 'relative')
                                                    I believe my relative's care is regularly reviewed and adjusted as needed.
                                                    @elseif($response->type == 'user')
                                                    My health and well-being have improved since receiving care here.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q10}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I feel valued and respected as a member of staff.
                                                    @elseif($response->type == 'relative')
                                                    Staff treat my relative with kindness, compassion, and dignity.
                                                    @elseif($response->type == 'user')
                                                    Staff treat me with kindness and respect.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q11}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I feel comfortable speaking up if I have concerns about patient safety or quality of care.
                                                    @elseif($response->type == 'relative')
                                                    My relative's wishes and preferences are respected.
                                                    @elseif($response->type == 'user')
                                                    I feel listened to, and my opinions are valued.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q12}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    My colleagues demonstrate kindness and compassion in their interactions with service users.
                                                    @elseif($response->type == 'relative')
                                                    Staff respond promptly and effectively to my relative's needs.
                                                    @elseif($response->type == 'user')
                                                    Staff respond quickly when I need assistance.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q13}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    The organisation prioritises the emotional well-being of those in our care.
                                                    @elseif($response->type == 'relative')
                                                    The organisation fosters a culture of empathy and understanding towards my relative.
                                                    @elseif($response->type == 'user')
                                                    Staff make me feel comfortable and cared for.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q14}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I am involved in decisions that affect my work and the care we provide.
                                                    @elseif($response->type == 'relative')
                                                    My relative's care plan focuses on their individual goals and priorities.
                                                    @elseif($response->type == 'user')
                                                    My care/support plan focuses on what's important to me.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q15}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    The organisation listens to and acts upon staff feedback.
                                                    @elseif($response->type == 'relative')
                                                    I feel listened to when I raise concerns about my relative's care.
                                                    @elseif($response->type == 'user')
                                                    I feel involved in decisions about my care and health.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q16}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    The organisation actively seeks and values feedback from service users about their care experiences.
                                                    @elseif($response->type == 'relative')
                                                    My relative's needs are met in a timely and effective manner.
                                                    @elseif($response->type == 'user')
                                                    Staff make sure I get the care and support I need, when I need it.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q17}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Our care plans are adaptable and responsive to the changing needs of service users.
                                                    @elseif($response->type == 'relative')
                                                    The organisation is open to feedback and makes changes based on my input.
                                                    @elseif($response->type == 'user')
                                                    Staff are open to my feedback and suggestions.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q18}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I feel that leaders in the organisation are competent and effective.
                                                    @elseif($response->type == 'relative')
                                                    The organisation seems well-run and focused on providing quality care.
                                                    @elseif($response->type == 'user')
                                                    I believe the organisation is committed to providing good care and support.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q19}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    The organisation's values are clear and guide our work.
                                                    @elseif($response->type == 'relative')
                                                    I feel comfortable raising concerns with the organisation's leadership.
                                                    @elseif($response->type == 'user')
                                                    I feel comfortable raising concerns or complaints.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q20}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I feel that the leaders in our organisation lead by example, demonstrating the values they expect from staff.
                                                    @elseif($response->type == 'relative')
                                                    The organisation values feedback from relatives and makes improvements based on it.
                                                    @elseif($response->type == 'user')
                                                    I see positive changes and improvements in the care and support I receive.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q21}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I am confident that the organisation is well-managed and sustainable.
                                                    @elseif($response->type == 'relative')
                                                    Leaders in the organisation demonstrate strong communication and decision-making skills.
                                                    @elseif($response->type == 'user')
                                                    Staff seem happy and well-supported in their roles.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q22}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Safe: How do our safety practices contribute to a positive work environment? What could be improved?
                                                    @elseif($response->type == 'relative')
                                                    Safe: What are your observations or concerns regarding the safety of your relative's care?
                                                    @elseif($response->type == 'user')
                                                    Safe: What are your thoughts or concerns about feeling safe in this care setting?
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q23}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Effective: How does our focus on evidence-based care impact your job satisfaction and the quality of care we provide?
                                                    @elseif($response->type == 'relative')
                                                    Effective: In what ways do you think the care provided to your relative could be improved?
                                                    @elseif($response->type == 'user')
                                                    Effective: In what ways could the care or services you receive be improved to better meet your needs?
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q24}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Caring: What specific actions or behaviours within our organisation contribute to a caring and compassionate workplace?
                                                    @elseif($response->type == 'relative')
                                                    Caring: What are your observations about the level of care and compassion shown towards your relative?
                                                    @elseif($response->type == 'user')
                                                    Caring: How do you feel about the way staff interact with you and show they care?
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q25}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Responsive: How does our responsiveness to service user needs and feedback affect your work experience?
                                                    @elseif($response->type == 'relative')
                                                    Responsive: How well do you feel the organisation responds to your relative's needs and concerns?
                                                    @elseif($response->type == 'user')
                                                    Responsive: How well do you feel your needs and concerns are addressed by the organisation?
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q26}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Well-led: How does the leadership in our organisation contribute to a positive work environment and high-quality care?
                                                    @elseif($response->type == 'relative')
                                                    Well-led: What are your observations or suggestions regarding the leadership and overall direction of the organization?
                                                    @elseif($response->type == 'user')
                                                    Well-led: What are your thoughts about the leadership and overall direction of the organisation?
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q27}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    How often do you receive feedback on your performance?
                                                    @elseif($response->type == 'relative')
                                                    Overall, I am satisfied with the quality of care/services provided to my relative.
                                                    @elseif($response->type == 'user')
                                                    Overall, I am satisfied with the quality of care/services provided to me.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q28}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    How would you rate your overall job satisfaction?
                                                    @else
                                                    I would recommend this organisation to others
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q29}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Do you feel that staff from diverse backgrounds are represented and valued in the organisation?
                                                    @elseif($response->type == 'relative')
                                                    I feel that my relative's needs are met by this organisation.
                                                    @elseif($response->type == 'user')
                                                    I feel that my needs are met by this organisation.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q30}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                @if($response->type == 'staff')
                                                To what extent do you feel that the organisation is committed to continuous improvement?
                                                @else
                                                I feel confident in the organisation's ability to provide safe and effective care.
                                                @endif
                                                </td>
                                                <td class="border">{{$response->Q31}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    What are the top three reasons you would (or would not) recommend this organisation as a place to work?
                                                    @elseif($response->type == 'relative')
                                                    What are the organisation's greatest strengths in caring for your relative?
                                                    @elseif($response->type == 'user')
                                                    What are the organisation's greatest strengths?
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q32}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    What are the top three reasons you would (or would not) recommend this service to someone seeking care?
                                                    @elseif($response->type == 'relative')
                                                    What are the areas where the organisation could improve in caring for your relative?
                                                    @elseif($response->type == 'user')
                                                    What are the areas where the organisation could improve?
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q33}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    What aspects of our service do you think could be improved to better meet the needs of service users?
                                                    @elseif($response->type == 'relative')
                                                    What additional feedback or suggestions would you like to provide regarding your relative's care?
                                                    @elseif($response->type == 'user')
                                                    What additional feedback or suggestions would you like to provide?
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q34}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I am supported by management on my well being.
                                                    @elseif($response->type == 'relative')
                                                    My relative's room is person centred.
                                                    @elseif($response->type == 'user')
                                                    I feel I can contribute to meetings.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q36}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    Management makes me feel part of a team.
                                                    @elseif($response->type == 'relative')
                                                    My relative is part of the menu planning.
                                                    @elseif($response->type == 'user')
                                                    I have choices in activities.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q37}}</td>
                                            </tr>
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    I am confident to report a safeguarding
                                                    @elseif($response->type == 'relative')
                                                    My relative has the opportunity to make a choice.
                                                    @elseif($response->type == 'user')
                                                    I can wake up and go to bed when I choose too.
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q38}}</td>
                                            </tr>
                                            @if($response->type != 'relative')
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    What are the organisation's strengths?
                                                    @elseif($response->type == 'user')
                                                    My family can visit me anytime
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q39}}</td>
                                            </tr>
                                            
                                            @endif
                                            @if($response->type == 'staff')
                                            <tr>
                                                <td class="border">
                                                    What are the organisation's weaknesses?
                                                </td>
                                                <td class="border">{{$response->Q40}}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td class="border">
                                                    @if($response->type == 'staff')
                                                    What can we do to improve the home?
                                                    @else
                                                    Optional Comments
                                                    @endif
                                                    </td>
                                                <td class="border">{{$response->Q35}}</td>
                                            </tr>
                                        </table>
                                    </div><!-- .nk-block -->
                                </div><!-- .card-inner -->
                            </div><!-- .card-content -->

                        </div><!-- .card-aside-wrap -->
                    </div><!-- .card -->
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>
<!-- content @e -->
@endsection
