 <!DOCTYPE html>
 <html>
   <head>
     <meta charset="UTF-8">
     <title>Quiz Online Testing</title>
     <style>
        body {
          font-family: Arial, Helvetica, sans-serif;
        }
        
        h1 {
          text-align: center;
        }
        
        form {
          width: 80%;
          margin: auto;
        }
        
        ol {
          counter-reset: question;
          list-style-type: none;
          padding-left: 0;
        }
        
        li {
          margin-bottom: 20px;
          counter-increment: question;
        }
        
        li h2:before {
          content: counter(question) ". ";
        }
        
        input[type=radio] {
          display: none;
        }
        
        input[type=radio] + label:before {
          content: "";
          display: inline-block;
          box-sizing: border-box;
          width: 20px;
          height: 20px;
          margin-right: 10px;
          border: 1px solid gray;
          vertical-align: middle;
          text-align: center;
          line-height: normal;
        }
        
        input[type=radio]:checked + label:before {
          content: "✔";
          background-color: green;
          color: white;
        }
        
        input[type=submit] {
          display: block;
          margin: auto;
        }
        
     </style>
   </head>
    <body>
 
     <h1>Quiz Online Testing</h1>
 
     <form id="quiz-form">
       <ol>
         <li>
           <h2>Question 1:</h2>
           <input type="radio" name="q1" value="a" id="q1a">
           <label for="q1a">Answer A</label><br>
           <input type="radio" name="q1" value="b" id="q1b">
           <label for="q1b">Answer B</label><br>
           <input type="radio" name="q1" value="c" id="q1c">
           <label for="q1c">Answer C</label><br>
         </li>
         <li>
           <h2>Question 2:</h2>
           <input type="radio" name="q2" value="a" id="q2a">
           <label for="q2a">Answer A</label><br>
           <input type="radio" name="q2" value="b" id="q2b">
           <label for="q2b">Answer B</label><br>
           <input type="radio" name="q2" value="c" id="q2c">
           <label for="q2c">Answer C</label><br>
         </li>
         <li>
           <h2>Question 3:</h2>
           <input type="radio" name="q3" value="a" id="q3a">
           <label for="q3a">Answer A</label><br>
           <input type="radio" name="q3" value="b" id="q3b">
           <label for="q3b">Answer B</label><br>
           <input type="radio" name="q3" value="c" id="q3c">
           <label for="q3c">Answer C</label><br>
         </li>
         <!-- add more questions here -->
       </ol>
       <input type="submit" value="Submit">
     </form>
 
   </body>
</html>

<script>
    $(function() {
      // handle form submission
      $('#quiz-form').submit(function(event) {
        event.preventDefault(); // prevent default form behavior
    
        // retrieve user answers
        var answers = [];
        $('input[type=radio]:checked').each(function(index) {
          answers.push($(this).val());
        });
    
        // do something with the answers
        console.log(answers);
      });
    });
    
</script>
 