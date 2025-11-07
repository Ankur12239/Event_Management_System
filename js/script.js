// toggle vendor category dropdown
function toggleCategory() {
  let role = document.getElementById("role").value;
  document.getElementById("vendorCategory").style.display =
    role === "vendor" ? "block" : "none";
}

// validate and send signup data using AJAX
function signupUser() {
  let name = document.getElementById("name").value.trim();
  let email = document.getElementById("email").value.trim();
  let password = document.getElementById("password").value.trim();
  let role = document.getElementById("role").value;
  let category = document.getElementById("category").value;

  if (!name || !email || !password || !role) {
    alert("All fields are required!");
    return false;
  }

  let xhr = new XMLHttpRequest();
  xhr.open("POST", "php/signup.php", true);
  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

  xhr.onload = function () {
    if (this.responseText.includes("success")) {
      alert("Signup successful! You can now login.");
      window.location.href = "login.html";
    } else {
      alert("Error during signup. Try again.");
      console.log(this.responseText);
    }
  };

  xhr.send(
    "name=" + name +
    "&email=" + email +
    "&password=" + password +
    "&role=" + role +
    "&category=" + category
  );

  return false;
}
