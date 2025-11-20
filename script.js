document.addEventListener("DOMContentLoaded", function () {
  const loginLink = document.getElementById("loginLink");
  const loginPopup = document.getElementById("loginPopup");
  const closePopup = document.getElementById("closePopup");

  loginLink.addEventListener("click", function () {
    loginPopup.style.display = "block";
  });

  closePopup.addEventListener("click", function () {
    loginPopup.style.display = "none";
  });

  // Close the popup if the user clicks outside of it
  window.addEventListener("click", function (event) {
    if (event.target === loginPopup) {
      loginPopup.style.display = "none";
    }
  });
});
