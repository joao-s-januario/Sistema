document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const user = document.getElementById("username").value.trim();
  const pass = document.getElementById("password").value.trim();

  if (user === "admin" && pass === "1234") {
    alert("Login efetuado com sucesso!");
  } else {
    alert("Usuário ou senha incorretos!");
  }
});
