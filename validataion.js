function validate_login() {
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();
  
    if (email === "" || password === "") {
      alert("Email and password cannot be empty!");
      return false; // Stop form from submitting
    }
  
    return true; // Everything is okay
  }

  function validate_register() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();
    let confirmPassword = document.getElementById("confirm_password").value.trim();

    if (email === "" || password === "" || confirmPassword === "") {
      alert("Email, password, and confirm password cannot be empty!");
      return false; // Stop form from submitting
    }

    if (password !== confirmPassword) {
      alert("Passwords do not match!");
      return false; // Stop form from submitting
    }

    return true; // Everything is okay    


    
  }
  