// Show splash screen for 2.5 seconds, then hide it
window.addEventListener("load", () => {
  const splash = document.getElementById("splash");
  const loginPage = document.getElementById("loginPage");

  setTimeout(() => {
    splash.style.display = "none";   // hide logo
    loginPage.classList.remove("hidden");  // show login
  }, 2500); // time in milliseconds (2.5 seconds)
});
