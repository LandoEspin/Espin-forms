<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register Form</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

  <form class="register-form" id="registerForm">
    <h2>Register</h2>

    <label for="firstname">First Name *</label>
    <input type="text" id="firstname" name="firstname" />
    <div class="error" id="firstnameError"></div>

    <label for="middlename">Middle Name *</label>
    <input type="text" id="middlename" name="middlename" />

    <label for="lastname">Last Name *</label>
    <input type="text" id="lastname" name="lastname" />
    <div class="error" id="lastnameError"></div>

    <label for="suffix">Suffix *</label>
    <input type="text" id="suffix" name="suffix"  />
    <div class="error" id="suffixError"></div>

    <label for="contactno">Contact Number *</label>
    <input type="text" id="contactno" name="contactno" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" required><br><br>
    <div class="error" id="contactError"></div>

    <label for="email">Email *</label>
    <input type="email" id="email" placeholder="Email" pattern="[a-zA-Z0-9_\-\.]+@([a-zA-Z0-9_\-\.]+)\.[a-zA-Z]{2,5}" required><br><br>
    <div class="error" id="emailError"></div>

    <label for="idno">ID Number *</label>
    <input type="text" id="idno" placeholder="ID NO." pattern="[A-Z]{4}-[0-9]{4}-[0-9]{2}-[0-9]{3}" required><br><br>
    <div class="error" id="idnoError"></div>

    <label for="batch">Batch *</label>
    <input type="text" id="batch" placeholder="Batch" pattern="[0-9]{2}" ><br><br>
    <div class="error" id="batchError"></div>

    <label for="technology">Technology *</label>
    <select id="technology" name="technology">
      <option value="electrical">Electrical Engineering Technology</option>
      <option value="computer">Computer Engineering Technology</option>
      <option value="electronics">Electronics Engineering Technology</option>
      <option value="mechanical">Mechanical Engineering Technology</option>
    </select>
    <div class="error" id="technologyError"></div>


    <button type="submit" id="submitBtn">Register</button>

    <div class="success" id="successMessage"></div>
  </form>

  <script src="./script.js"></script>
</body>
</html>
