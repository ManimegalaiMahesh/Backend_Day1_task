<?php
date_default_timezone_set('Asia/Kolkata');
$message = "Welcome to Backend Development Internship";
include 'includes/header.php';
?>
    <h1><?php echo $message; ?></h1>
    <p>Current date and time: <?php echo date('d-m-Y h:i:s A'); ?></p>
    <p>PHP version: <?php echo phpversion(); ?></p>
<?php
include 'includes/footer.php';

/*
SELF-REFLECTION ANSWERS

Conceptual
1. What is backend development?
   The server side of an application. It handles logic, data and security.
2. Why is PHP widely used?
   It is free, easy to learn, made for the web, works well with MySQL and most hosts support it.
3. What is the purpose of MySQL?
   To store, organise and retrieve data using SQL.
4. What is CRUD?
   Create, Read, Update, Delete: the four basic operations on data.

Code understanding
1. How does PHP execute on the server?
   The browser sends a request, Apache passes the .php file to PHP,
   PHP runs the code and only the output (HTML) goes back to the browser.
2. Why is localhost used during development?
   We can build and test on our own computer safely, without internet hosting.

Critical thinking
1. Why is requirement analysis important?
   It shows what to build before coding, which avoids missing features and rework.
2. What if the project structure is not organised?
   Files are hard to find, code gets repeated, bugs are harder to fix and teamwork suffers.
*/
