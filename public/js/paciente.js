function switchPatientTab(tabId, menuElement) {
  switchDashboardTab("pat", tabId, menuElement);
}

async function enviarMensajeIA(event) {
  event.preventDefault();
  const input = document.getElementById("chat-input");
  const container = document.getElementById("chat-messages");
  const endpoint = document.getElementById("chat-form")?.getAttribute("data-endpoint");
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");
  const texto = input.value.trim();

  if (!texto || !endpoint) return;

  const userBubble = document.createElement("div");
  userBubble.className = "chat-bubble user";
  userBubble.textContent = texto;
  container.appendChild(userBubble);
  input.value = "";
  container.scrollTop = container.scrollHeight;

  try {
    const res = await fetch(endpoint, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        "X-CSRF-TOKEN": csrf || "",
      },
      body: JSON.stringify({ mensaje: texto }),
    });
    const data = await res.json();
    const botBubble = document.createElement("div");
    botBubble.className = "chat-bubble bot";
    botBubble.textContent = data.respuesta || "Estoy aquí para apoyarte.";
    container.appendChild(botBubble);
  } catch (err) {
    const errBubble = document.createElement("div");
    errBubble.className = "chat-bubble bot";
    errBubble.textContent = "No se pudo conectar con el asistente en este momento.";
    container.appendChild(errBubble);
  }

  container.scrollTop = container.scrollHeight;
}
