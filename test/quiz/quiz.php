<?php include("../include/Header.php")  ?>

<div class="container">
  <h2>Dynamic Tabs</h2>
  <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#home">Home</a></li>
    <li><a data-toggle="tab" href="#menu1">Menu 1</a></li>
    <li><a data-toggle="tab" href="#menu2">Menu 2</a></li>
    <li><a data-toggle="tab" href="#menu3">Menu 3</a></li>
  </ul>

  <div class="tab-content">
    <div id="home" class="tab-pane fade in active">
      <h3>HOME</h3>

        <div class="d-flex justify-content-center row">
            <div class="col-md-10 col-lg-10">
                <div class="border">
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row justify-content-between align-items-center mcq">
                            <h4>MCQ Quiz</h4><span>(5 of 20)</span></div>
                    </div>
                    <div class="question bg-white p-3 border-bottom">
                        <div class="d-flex flex-row align-items-center question-title">
                            <h3 class="text-danger">Q.</h3>
                            <h5 class="mt-1 ml-2">Which of the following country has largest population?</h5>
                        </div><div class="ans ml-2">
                            <label class="radio"> <input type="radio" name="brazil" value="brazil"> <span>Brazil</span>
                            </label>    
                            </div><div class="ans ml-2">
                            <label class="radio"> <input type="radio" name="Germany" value="Germany"> <span>Germany</span>
                            </label>    
                            </div><div class="ans ml-2">
                            <label class="radio"> <input type="radio" name="Indonesia" value="Indonesia"> <span>Indonesia</span>
                            </label>    
                            </div><div class="ans ml-2">
                            <label class="radio"> <input type="radio" name="Russia" value="Russia"> <span>Russia</span>
                            </label>    
                            </div></div>
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 bg-white"><button class="btn btn-primary d-flex align-items-center btn-danger" type="button"><i class="fa fa-angle-left mt-1 mr-1"></i>&nbsp;previous</button><button class="btn btn-primary border-success align-items-center btn-success" type="button">Next<i class="fa fa-angle-right ml-2"></i></button></div>
                </div>
            </div>
        </div>
        
    </div>
    <div id="menu1" class="tab-pane fade">
      <h3>Menu 1</h3>
      <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
    </div>
    <div id="menu2" class="tab-pane fade">
      <h3>Menu 2</h3>
      <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam.</p>
    </div>
    <div id="menu3" class="tab-pane fade">
      <h3>Menu 3</h3>
      <p>Eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
    </div>
  </div>
</div>


questions
- id (int)
- question_text (varchar)

answers
- id (int)
- question_id (int)
- answer_text (varchar)
- is_correct (tinyint)
<form method="post" action="quiz.php">
  <p>Question 1: What is the capital of France?</p>
  <input type="radio" name="q1" value="a"> London<br>
  <input type="radio" name="q1" value="b"> Paris<br>
  <input type="radio" name="q1" value="c"> Berlin<br>

  <p>Question 2: What is the largest continent in the world?</p>
  <input type="radio" name="q2" value="a"> Europe<br>
  <input type="radio" name="q2" value="b"> Asia<br>
  <input type="radio" name="q2" value="c"> North America<br>

  <input type="submit" name="submit" value="Submit">
</form>
<?php
// Connect to the database
$db = mysqli_connect('localhost', 'username', 'password', 'database_name');

// Get the answers from the POST data
$q1_answer = $_POST['q1'];
$q2_answer = $_POST['q2'];

// Query the database for the correct answers
$q1_query = "SELECT * FROM answers WHERE question_id = 1 AND is_correct = 1";
$q2_query = "SELECT * FROM answers WHERE question_id = 2 AND is_correct = 1";
$q1_result = mysqli_query($db, $q1_query);
$q2_result = mysqli_query($db, $q2_query);
$q1_row = mysqli_fetch_assoc($q1_result);
$q2_row = mysqli_fetch_assoc($q2_result);

// Check the answers and calculate the score
$score = 0;
if ($q1_answer == $q1_row['id']) {
  $score++;
}
if ($q2_answer == $q2_row['id']) {
  $score++;
}

// Display the results
echo "You scored $score out of 2.";
?>




