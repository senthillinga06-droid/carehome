<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Survey</title>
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

        th,
        td {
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
            justify-content: center;
            /* Center horizontally */
            align-items: center;
            /* Center vertically if needed */

        }

        .button {
            padding: 10px 20px;
            font-size: 12px;
            background-color: #4b92df;
            /* Primary button color */
            color: white;
            /* Text color */
            border: none;
            /* Remove default border */
            border-radius: 4px;
            /* Optional, for rounded corners */
            cursor: pointer;
            /* Change cursor to pointer on hover */
            transition: background-color 0.3s ease;
            /* Smooth transition for hover effect */
        }

        .button:hover {
            background-color: #0056b3;
            /* Darker color on hover */
        }

.flipped-text {
    transform: rotate(180deg); /* Flip horizontally */
    writing-mode: vertical-lr; /* Vertical text direction */
    text-align: center;
    background-color: rgb(171, 133, 207);
  }
        @media only screen and (max-width: 768px) {
            body {
                margin: 20px;
                width: 372px;
                font-size: 10px;
                overflow-x: hidden;
                /* Prevent horizontal scroll */
            }

            table {
                width: 100%;

            }

        }
        @supports (-webkit-touch-callout: none) {
  @media (max-width: 1024px) {
    .flipped-text {
      /* Custom styles for Safari on iOS */
      transform: rotate(0deg); /* Disable or adjust the rotation */
      writing-mode: horizontal-tb; /* Adjust writing mode */
    }
  }
}
    </style>
</head>
<body>
    <form action="{{route('survey.store',['type' => 'staff'])}}" method="POST">
        @csrf
        
        <table style="font-size: 19px;
    border: 2px solid #e21f3c; 
    border-collapse: collapse;">
            <tr>
                <td style="font-size: 16px;">
                    <center><b>Staff Survey</b></center>
                </td>
            </tr>
        </table>
        @if($errors->any())
            <div style="color:white;font-weight:bold;background:red;opacity:0.5;padding:10px;"><h4>Please answer to all questions.</h4></div>
        @endif
        <table>
            <tr>
                <td bgcolor="d9d9d9" style="font-size: 14px;"> <strong>Service:</strong> </td>
                <td>
                    <select name="q1">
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

        <table>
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
                    <td>I feel I have the training and resources to do my job well.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q3" required></td>required
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q3" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q3" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q3" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q3" required></td>
                </tr>
                <tr>
                    <td>I am confident in my ability to provide safe and compassionate care.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q4" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q4" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q4" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q4" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q4" required></td>
                </tr>
                <tr>
                    <td>The organisation prioritises patient/service user safety.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q5" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q5" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q5" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q5" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q5" required></td>
                </tr>
                <tr>
                    <td>Our safety protocols and procedures are clear, up-to-date, and regularly reviewed.</td>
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
                    <td>Communication between teams and departments is effective.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q7" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q7" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q7" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q7" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q7" required></td>
                </tr>
                <tr>
                    <td>I feel supported to learn and develop in my role.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q8" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q8" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q8" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q8" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q8" required></td>
                </tr>
                <tr>
                    <td>I am encouraged to share ideas and contribute to improvements.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q9" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q9" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q9" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q9" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q9" required></td>
                </tr>
                <tr>
                    <td>The organisation actively seeks and uses feedback to improve care.</td>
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
                    <td>I feel valued and respected as a member of staff.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q11" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q11" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q11" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q11" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q11" required></td>
                </tr>
                <tr>
                    <td>I feel comfortable speaking up if I have concerns about patient safety or quality of care.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q12" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q12" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q12" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q12" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q12" required></td>
                </tr>
                <tr>
                    <td>My colleagues demonstrate kindness and compassion in their interactions with service users.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q13" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q13" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q13" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q13" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q13" required></td>
                </tr>
                <tr>
                    <td>The organisation prioritises the emotional well-being of those in our care.</td>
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
                    <td>I am involved in decisions that affect my work and the care we provide.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q15" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q15" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q15" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q15" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q15" required></td>
                </tr>
                <tr>
                    <td>The organisation listens to and acts upon staff feedback.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q16" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q16" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q16" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q16" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q16" required></td>
                </tr>
                <tr>
                    <td>The organisation actively seeks and values feedback from service users about their care experiences.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q17" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q17" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q17" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q17" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q17" required></td>
                </tr>
                <tr>
                    <td>Our care plans are adaptable and responsive to the changing needs of service users.</td>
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
                    <td>I feel that leaders in the organisation are competent and effective.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q19" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q19" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q19" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q19" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q19" required></td>
                </tr>
                <tr>
                    <td>The organisation's values are clear and guide our work.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q20" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q20" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q20" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q20" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q20" required></td>
                </tr>
                <tr>
                    <td>I feel that the leaders in our organisation lead by example, demonstrating the values they expect from staff.</td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Agree" name="q21" required></td>
                    <td style="text-align: center;"><input type="radio" value="Agree" name="q21" required></td>
                    <td style="text-align: center;"><input type="radio" value="Unsure" name="q21" required></td>
                    <td style="text-align: center;"><input type="radio" value="Disagree" name="q21" required></td>
                    <td style="text-align: center;"><input type="radio" value="Strongly Disagree" name="q21" required></td>
                </tr>
                <tr>
                    <td>I am confident that the organisation is well-managed and sustainable.</td>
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
                <td bgcolor="lightblue">
                    <center>
                        <h2>Open-Ended Questions</h2>
                    </center>
                </td>
            </tr>

            <div class="questions">
                <tr>
                    <td bgcolor="d9d9d9">
                        <p><strong>Safe:</strong> How do our safety practices contribute to a positive work environment? What could be improved?</p>
                    </td>
                </tr>
                <tr>
                    <td><textarea name="q23" required></textarea></td>
                </tr>

                <tr>
                    <td bgcolor="d9d9d9">
                        <p><strong>Effective:</strong> How does our focus on evidence-based care impact your job satisfaction and the quality of care we provide?</p>
                    </td>
                </tr>
                <tr>
                    <td><textarea name="q24" required></textarea></td>
                </tr>

                <tr>
                    <td bgcolor="d9d9d9">
                        <p><strong>Caring:</strong> What specific actions or behaviours within our organisation contribute to a caring and compassionate workplace?</p>
                    </td>
                </tr>

                <tr>
                    <td><textarea name="q25" required></textarea></td>
                </tr>

                <tr>
                    <td bgcolor="d9d9d9">
                        <p><strong>Responsive:</strong> How does our responsiveness to service user needs and feedback affect your work experience?</p>
                    </td>
                </tr>
                <tr>
                    <td><textarea name="q26" required></textarea></td>
                </tr>

                <tr>
                    <td bgcolor="d9d9d9">
                        <p><strong>Well-led:</strong> How does the leadership in our organisation contribute to a positive work environment and high-quality care?</p>
                    </td>
                </tr>
                <tr>
                    <td><textarea name="q27" required></textarea></td>
                </tr>
            </div>
        </table>


        <table>
            <th colspan="5" bgcolor="lightblue">
                <h2>Closed-Ended Questions</h2>
            </th>
            <tbody>
                <tr>
                    <td>How often do you receive feedback on your performance?</td>
                    <td>Regularly <br><input type="radio" name="q28" value="Regularly" required> </td>
                    <td>Occasionally<br><input type="radio" name="q28" value="Occasionally" required> </td>
                    <td>Rarely<br><input type="radio" name="q28" value="Rarely" required> </td>
                    <td>Never<br><input type="radio" name="q28" value="Never" required> </td>
                </tr>
                <tr>
                    <td>How would you rate your overall job satisfaction?</td>
                    <td>Excellent<br><input type="radio" name="q29" value="Excellent" required> </td>
                    <td>Good<br><input type="radio" name="q29" value="Good" required> </td>
                    <td>Not Very<br><input type="radio" name="q29" value="Not Very" required> </td>
                    <td>Not at all<br><input type="radio" name="q29" value="Not at all" required> </td>
                </tr>
                <tr>
                    <td>Do you feel that staff from diverse backgrounds are represented and valued in the organisation?</td>
                    <td>Definitely<br><input type="radio" name="q30" value="Definitely" required> </td>
                    <td>Mostly<br><input type="radio" name="q30" value="Mostly" required> </td>
                    <td>Not really<br><input type="radio" name="q30" value="Not really" required> </td>
                    <td>Not at all<br><input type="radio" name="q30" value="Not at all" required> </td>
            </tr>
            <tr>
                <td>To what extent do you feel that the organisation is committed to continuous improvement?</td>
                <td>Very Much<br><input type="radio" name="q31" value="Very Much" required> </td>
                    <td>Somewhat<br><input type="radio" name="q31" value="Somewhat" required> </td>
                    <td>Not Very<br><input type="radio" name="q31" value="Not Very" required> </td>
                    <td>Not at all<br><input type="radio" name="q31" value="Not at all" required> </td>
            </tr>
            <tr>
                <td>I am supported by management on my well being </td>
                <td>Regularly <br><input type="radio" name="q36" value="Regularly" required> </td>
                <td>Occasionally<br><input type="radio" name="q36" value="Occasionally" required> </td>
                <td>Rarely<br><input type="radio" name="q36" value="Rarely" required> </td>
                <td>Never<br><input type="radio" name="q36" value="Never" required> </td>
            </tr>
            <tr>
                <td>Management makes me feel part of a team </td>
                <td>Regularly <br><input type="radio" name="q37" value="Regularly" required> </td>
                <td>Occasionally<br><input type="radio" name="q37" value="Occasionally" required> </td>
                <td>Rarely<br><input type="radio" name="q37" value="Rarely" required> </td>
                <td>Never<br><input type="radio" name="q37" value="Never" required> </td>
            </tr>
            <tr>
                <td>I am confident to report a safeguarding </td>
                <td>Regularly <br><input type="radio" name="q38" value="Regularly" required> </td>
                <td>Occasionally<br><input type="radio" name="q38" value="Occasionally" required> </td>
                <td>Rarely<br><input type="radio" name="q38" value="Rarely" required> </td>
                <td>Never<br><input type="radio" name="q38" value="Never" required> </td>
            </tr>
            </tbody>
        </table>

        <table>
            <th bgcolor="BEBEBE">
                <h2>Job Satisfaction</h2>
            </th>

            <div class="questions">
                <tr>
                    <td bgcolor="d9d9d9">
                        <p><strong>What are the top three reasons you would (or would not) recommend this organisation as a place to work?</strong></p>
                    </td>
                </tr>
                <tr>
                    <td><textarea name="q32" required></textarea></td>
                </tr>

                <tr>
                    <td bgcolor="d9d9d9">
                        <p><strong>What are the top three reasons you would (or would not) recommend this service to someone seeking care?</strong></p>
                    </td>
                </tr>
                <tr>
                    <td><textarea name="q33" required></textarea></td>
                </tr>

                <tr>
                    <td bgcolor="d9d9d9">
                        <p><strong>What aspects of our service do you think could be improved to better meet the needs of service users?</strong></p>
                    </td>
                </tr>
                <tr>
                    <td><textarea name="q34" required></textarea></td>
                </tr>

                <tr>
                    <td bgcolor="#D3A6D0">
                        <center>
                            <h3><strong>Comments</strong></h3>
                        </center>
                    </td>
                </tr>
               
                <tr>
                    <td bgcolor="#d9d9d9">
                        
                            <h3><strong>What can we do to improve the home?</strong></h3>
                        
                    </td>
                </tr>
                <tr>
                    <td><textarea name="q35" required></textarea></td>
                </tr>
                
                <tr>
                    <td bgcolor="#d9d9d9">
                    <h3><strong>What are the organisation's strengths?</strong></h3>
                </td>
                </tr>
                <tr>
                    <td><textarea name="q39" required></textarea></td>
                </tr>
                <tr>
                    <td bgcolor="#d9d9d9">
                    <h3><strong>What are the organisation's weaknesses?</strong></h3>
                </td>
                </tr>
                <tr>
                    <td><textarea name="q40" required></textarea></td>
                </tr>
            </div>
        </table>

        <div class="button-container">
            <input type="submit" class="button" value="Submit">
        </div>
    </form>

</body>
</html>
