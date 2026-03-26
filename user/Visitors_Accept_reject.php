<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Visitor Entry</title>
<style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: #add8e6; /* Light blue background color */
  }

  #container {
    background-color: #000; /* Black box color */
    color: #fff; /* Text color */
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
    text-align: center;
  }

  h1 {
    margin-bottom: 20px;
  }

  p {
    margin-bottom: 20px;
  }

  img {
    width: 200px;
    border-radius: 50%;
    margin-bottom: 20px;
  }

  button {
    padding: 10px 20px;
    margin: 0 10px;
    font-size: 16px;
    cursor: pointer;
    border: none;
    border-radius: 5px;
    outline: none;
  }

  #accept {
    background-color: #4caf50;
    color: #fff;
  }

  #reject {
    background-color: #f44336;
    color: #fff;
  }
</style>
</head>
<body>

<div id="container">
  <img src="visitor_photo.jpg" alt="Visitor Photo">
  <p>Please choose whether you accept or reject entry into our society.</p>
  <button id="accept">Accept</button>
  <button id="reject">Reject</button>
</div>

</body>
</html>
