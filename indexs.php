<!DOCTYPE html>
<html>
<head>
 <title>Student Search</title>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
 <script type="text/javascript">
 $(document).ready(function(){
 $("#search").keyup(function(){
 var query = $(this).val();
 if(query != ''){
 $.ajax({
 url: 'search.php',
 method: 'POST',
 data: {query:query},
 success: function(data){
 $('#result').html(data);
 }
 });
 }
 });
 });
 </script>
</head>
<body>
 <h2>Search Policy</h2>
 <input type="text" name="search" id="search" placeholder="Enter name policy">
<br><br>
 <div id="result"></div>
</body>
</html>
