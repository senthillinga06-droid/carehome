<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Survey</title>
    <style>
        body {
            font-family: Calibri, sans-serif;
            font-size: 12px;
            margin: 40px;
            overscroll-behavior: none;

        }
        
        h1 {
            text-align: center;
            font-size: 16pt;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .section-title {
            font-weight: bold;
            background-color: #d9d9d9d4;
            padding: 10px;
            border: 1px solid black;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            text-align: center;
            font-weight: bold;
        }
        textarea {
            width: 100%;
            height: 80px;
            margin-bottom: 20px;
        }
        select , input[type = "date"] {
            width: 100%;
            height: 80px;
            margin-bottom: 20px;
        }
        .questions {
            margin-bottom: 20px;
        }
        .questions p {
            margin: 5px 0;
        }
        .button-container {
            display: flex;
            justify-content: center; /* Center horizontally */
            align-items: center;     /* Center vertically if needed */
            
        }

        .button {
            padding: 10px 20px;
            font-size: 12px;
            background-color: #4b92df; /* Primary button color */
            color: white;             /* Text color */
            border: none;             /* Remove default border */
            border-radius: 4px;       /* Optional, for rounded corners */
            cursor: pointer;          /* Change cursor to pointer on hover */
            transition: background-color 0.3s ease; /* Smooth transition for hover effect */
        }

        .button:hover {
            background-color: #0056b3; /* Darker color on hover */
        }

        
        @media only screen and (max-width: 768px) {
            body {
                margin: 10px;
                width: 372px;
                font-size: 10px;
                overflow-x: hidden; /* Prevent horizontal scroll */
            }
            table {
                width: 100%;
                
            }
            
        }
        
       .flipped-text {
    transform: rotate(180deg); /* Flip horizontally */
    writing-mode: vertical-lr; /* Vertical text direction */
    text-align: center;
    background-color: rgb(171, 133, 207);
  }
        @supports (-webkit-touch-callout: none) {
  @media (max-width: 1024px) {
    .flipped-text {
      /* Custom styles for Safari on iOS */
      transform: rotate(0deg); /* Disable or adjust the rotation */
      writing-mode: horizontal-tb; /* Adjust writing mode */
    }
  }
    </style>
</head>
<body>
    <form action="{{route('survey.store',['type' => 'user'])}}" method="POST">
        @csrf
    <table style="font-size: 19px;
    border: 2px solid #e21f3c; 
    border-collapse: collapse;">
        <tr>
            <td style="font-size: 16px;"><center><b>Service User Survey </b></center></td>
        </tr>
    </table>
    @if($errors->any())
            <div style="color:white;font-weight:bold;background:red;opacity:0.5;padding:10px;">Please answer to all questions.</div>
        @endif
    <table >
        <tr>
            <td bgcolor="d9d9d9" style="font-size: 14px;"> <strong>Service:</strong> </td>
            <td>
                <select name="q1" required>
                        <option selected disabled>Select a Service Place</option>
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
            </td>
            <td bgcolor="d9d9d9" style="font-size: 14px;"> <strong>Date Completed:</strong> </td>
            <td><input type="date" name="q2" id="" required></td>
        </tr>
        
    
    </table>

    <table >
        <thead>
            <tr>
                <th colspan="2" bgcolor="lightblue">STATEMENT</th>
                <th colspan="6" bgcolor="lightblue">SCALE</th>
                
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="section-title" colspan="2"></td>
                <th bgcolor="d9d9d9">Strongly Agree</th>
                <th bgcolor="d9d9d9">Agree</th>
                <th bgcolor="d9d9d9">Unsure</th>
                <th bgcolor="d9d9d9">Disagree</th>
                <th bgcolor="d9d9d9">Strongly Disagree</th>
            </tr>
            <tr>
                <td rowspan="4" class="flipped-text">SAFE</td>
                <td>I feel safe and well-cared for here.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q3" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q3" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q3" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q3" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q3"></td>
            </tr>
            <tr>
                <td>The people looking after me know what to do to keep me safe.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q4" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q4" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q4" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q4" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q4" required></td>
            </tr>
            <tr>
                <td>I know who to talk to if I have any worries or concerns.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q5" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q5" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q5" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q5" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q5" required></td>
            </tr>
            <tr>
                <td>My environment feels clean, tidy, and safe.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q6" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q6" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q6" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q6" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q6" required></td>
            </tr>
            
            <tr>
                <td class="section-title" colspan="7"></td>
            </tr>
            <tr>
                <td rowspan="4" class="flipped-text">EFFECTIVE</td>
                <td>My care and support plan helps me meet my goals.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q7" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q7" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q7" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q7" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q7" required></td>
            </tr>
            <tr>
                <td>The staff use the best information and treatments to help me.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q8" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q8" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q8" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q8" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q8" required></td>
            </tr>
            <tr>
                <td>The people caring for me work well together as a team.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q9" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q9" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q9" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q9" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q9" required></td>
            </tr>
            <tr>
                <td>My health and well-being have improved since receiving care here.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q10" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q10" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q10" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q10" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q10" required></td>
            </tr>
            
            <tr>
                <td class="section-title" colspan="7"></td>
            </tr>
            <tr>
                <td rowspan="4" class="flipped-text">CARING</td>
                <td>Staff treat me with kindness and respect.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q11" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q11" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q11" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q11" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q11" required></td>
            </tr>
            <tr>
                <td>I feel listened to, and my opinions are valued.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q12" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q12" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q12" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q12" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q12" required></td>
            </tr>
            <tr>
                <td>Staff respond quickly when I need assistance.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q13" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q13" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q13" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q13" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q13" required></td>
            </tr>
            <tr>
                <td>Staff make me feel comfortable and cared for.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q14" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q14" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q14" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q14" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q14" required></td>
            </tr>
            
            <tr>
                <td class="section-title" colspan="7"></td>
            </tr>
            <tr>
                <td rowspan="4" class="flipped-text">RESPONSIVE</td>
                <td>My care/support plan focuses on what's important to me.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q15" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q15" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q15" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q15" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q15" required></td>
            </tr>
            <tr>
                <td>I feel involved in decisions about my care and health.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q16" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q16" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q16" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q16" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q16" required></td>
            </tr>
            <tr>
                <td>Staff make sure I get the care and support I need, when I need it.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q17" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q17" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q17" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q17" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q17" required></td>
            </tr>
            <tr>
                <td>Staff are open to my feedback and suggestions.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q18" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q18" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q18" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q18" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q18" required></td>
            </tr>
            
            <tr>
                <td class="section-title" colspan="7"></td>
            </tr>
            <tr>
                <td rowspan="4" class="flipped-text">WELL-LED</td>
                <td>I believe the organisation is committed to providing good care and support.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q19" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q19" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q19" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q19" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q19" required></td>
            </tr>
            <tr>
                <td>I feel comfortable raising concerns or complaints.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q20" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q20" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q20" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q20" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q20" required></td>
            </tr>
            <tr>
                <td>I see positive changes and improvements in the care and support I receive.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q21" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q21" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q21" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q21" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q21" required></td>
            </tr>
            <tr>
                <td>Staff seem happy and well-supported in their roles.</td>
                <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q22" required></td>
                <td style="text-align: center;"><input type="radio" value="Agree" name="q22" required></td>
                <td style="text-align: center;"><input type="radio" value="Unsure" name="q22" required></td>
                <td style="text-align: center;"><input type="radio" value="Disagree" name="q22" required></td>
                <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q22" required></td>
            </tr>
            
        </tbody>
    </table>

    <table>
        <tr>
            <td bgcolor="lightblue"><center><h2>Open-Ended Questions</h2></center></td>
        </tr>
    
    <div class="questions">
        <tr>
            <td bgcolor="d9d9d9"><p><strong>Safe:</strong>  What are your thoughts or concerns about feeling safe in this care setting?</p></td>
        </tr>
        <tr>
            <td><textarea name="q23" required></textarea></td>
        </tr>

        <tr>
            <td bgcolor="d9d9d9"><p><strong>Effective:</strong> In what ways could the care or services you receive be improved to better meet your needs?</p></td>
        </tr>
        <tr>
            <td><textarea name="q24" required></textarea></td>
        </tr>

        <tr>
            <td bgcolor="d9d9d9"><p><strong>Caring:</strong> How do you feel about the way staff interact with you and show they care?</p></td>
        </tr>

        <tr>
            <td><textarea name="q25" required></textarea></td>
        </tr>

        <tr>
            <td bgcolor="d9d9d9"><p><strong>Responsive:</strong> How well do you feel your needs and concerns are addressed by the organisation?</p></td>
        </tr>
        <tr>
            <td><textarea name="q26" required></textarea></td></tr>

        <tr>
            <td bgcolor="d9d9d9"><p><strong>Well-led:</strong> What are your thoughts about the leadership and overall direction of the organisation?</p></td>
        </tr>
        <tr>
            <td><textarea name="q27" required></textarea></td>
        </tr>
    </div>
    </table>

    
    <table >
        <th colspan="5" bgcolor="lightblue"><h2>Closed-Ended Questions</h2></th>
        <tbody>
            <tr>
                <td>Overall, I am satisfied with the quality of care/services provided to me.</td>
                <td>Agree<br><input type="radio" name="q28" value="Agree" required> </td>
                <td>Unsure<br><input type="radio" name="q28" value="Unsure" required> </td>
                <td>Disagree<br><input type="radio" name="q28" value="Disagree" required> </td>
                <td>N/A<br><input type="radio" name="q28" value="N/A" required> </td>
            </tr>
            <tr>
                <td>I would recommend this organisation to others.</td>
                <td>Agree<br><input type="radio" name="q29" value="Agree" required> </td>
                <td>Unsure<br><input type="radio" name="q29" value="Unsure" required> </td>
                <td>Disagree<br><input type="radio" name="q29" value="Disagree" required> </td>
                <td>N/A<br><input type="radio" name="q29" value="N/A" required> </td>
            </tr>
            <tr>
                <td>I feel that my needs are met by this organisation.</td>
                <td>Agree<br><input type="radio" name="q30" value="Agree" required> </td>
                <td>Unsure<br><input type="radio" name="q30" value="Unsure" required> </td>
                <td>Disagree<br><input type="radio" name="q30" value="Disagree" required> </td>
                <td>N/A<br><input type="radio" name="q30" value="N/A" required> </td>
            </tr>
            <tr>
                <td>I feel confident in the organisation's ability to provide safe and effective care.</td>
                <td>Agree<br><input type="radio" name="q31" value="Agree" required> </td>
                <td>Unsure<br><input type="radio" name="q31" value="Unsure" required> </td>
                <td>Disagree<br><input type="radio" name="q31" value="Disagree" required> </td>
                <td>N/A<br><input type="radio" name="q31" value="N/A" required> </td>
            </tr>
            
            <tr>
                <td>I feel I can contribute to meetings.</td>
                <td>Agree<br><input type="radio" name="q36" value="Agree" required> </td>
                <td>Unsure<br><input type="radio" name="q36" value="Unsure" required> </td>
                <td>Disagree<br><input type="radio" name="q36" value="Disagree" required> </td>
                <td>N/A<br><input type="radio" name="q36" value="N/A" required> </td>
            </tr>
            <tr>
                <td>I have choices in activities.</td>
                <td>Agree<br><input type="radio" name="q37" value="Agree" required> </td>
                <td>Unsure<br><input type="radio" name="q37" value="Unsure" required> </td>
                <td>Disagree<br><input type="radio" name="q37" value="Disagree" required> </td>
                <td>N/A<br><input type="radio" name="q37" value="N/A" required> </td>
            </tr>
            <tr>
                <td>I can wake up and go to bed when I choose too.</td>
                <td>Agree<br><input type="radio" name="q38" value="Agree" required> </td>
                <td>Unsure<br><input type="radio" name="q38" value="Unsure" required> </td>
                <td>Disagree<br><input type="radio" name="q38" value="Disagree" required> </td>
                <td>N/A<br><input type="radio" name="q38" value="N/A" required> </td>
            </tr>
            <tr>
                <td>My family can visit me anytime</td>
                <td>Agree<br><input type="radio" name="q39" value="Agree" required> </td>
                <td>Unsure<br><input type="radio" name="q39" value="Unsure" required> </td>
                <td>Disagree<br><input type="radio" name="q39" value="Disagree" required> </td>
                <td>N/A<br><input type="radio" name="q39" value="N/A" required> </td>
            </tr>
        </tbody>
    </table>

    <table >
        <th bgcolor="BEBEBE"><h2>Satisfaction</h2></th>
    
    <div class="questions">
        <tr>
            <td bgcolor="d9d9d9"><p><strong>What are the organisation's greatest strengths?</strong></p></td>
        </tr>
        <tr><td><textarea name="q32" required></textarea></td></tr>

        <tr>
            <td bgcolor="d9d9d9"><p><strong>What are the areas where the organisation could improve?</strong></p></td>
        </tr>
        <tr>
            <td><textarea name="q33" required></textarea></td>
        </tr>

        <tr>
            <td bgcolor="d9d9d9"><p><strong></strong>What additional feedback or suggestions would you like to provide?</p></td>
        </tr>
        <tr>
            <td><textarea name="q34" required></textarea></td>
        </tr>

        <tr>
            <td bgcolor="#D3A6D0"><center><h3><strong>Optional Comments</strong></h3></center></td>
        </tr>
        <tr>
            <td><textarea name="q35" required></textarea></td>
        </tr>
    </div>
    </table>

        <div class="button-container">
            <input type="submit" class="button" value="Submit" >
        </div>
        
        
    </form>

</body>
</html>
