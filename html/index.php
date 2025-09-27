<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Orso Feeder Control</title>
  <style>
    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background-color: #1e1e2f;
      color: #f0f0f0;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    h1 {
      margin-bottom: 20px;
      font-size: 2rem;
      color: #00bcd4;
    }

#status-area {
  margin: 10px 0 20px;
  text-align: center;
}

.status-message {
  background-color: #2e7d32;
  color: #fff;
  padding: 10px 20px;
  border-radius: 5px;
  display: inline-block;
  font-weight: bold;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}


    .video-container {
      width: 100%;
      max-width: 720px;
      background-color: #000;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.5);
      margin-bottom: 30px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .video-container img {
      width: 100%;
      height: auto;
      display: block;
    }



    .button-panel {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      justify-content: center;
    }

    .control-button {
      background-color: #00bcd4;
      color: white;
      border: none;
      padding: 15px 25px;
      font-size: 1rem;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      min-width: 150px;
    }

    .control-button:hover {
      background-color: #0097a7;
    }

    form {
      display: inline;
    }
  </style>
</head>
<body>

  <h1>Orso's Feeder Control Panel</h1>


<div class="video-container">
  <img id="placeholder" src="loading.png" alt="Loading stream..." />
  <!-- MJPEG stream will be added by JS -->
</div>



  <div class="button-panel">

<form data-action="dispense1.php" class="action-form">
  <button class="control-button" type="button">Dispense #1</button>
</form>

<form data-action="dispense2.php" class="action-form">
  <button class="control-button" type="button">Dispense #2</button>
</form>

<form data-action="clear.php" class="action-form">
      <button class="control-button" type="button">Clear Dispensers</button>
</form>

<form data-action="callpet.php" class="action-form">
      <button class="control-button" type="button">Call Orso</button>
</form>
  </div>

<div id="status-area">
  <?php if (isset($_GET['msg'])): ?>
    <div class="status-message"><?php echo htmlspecialchars($_GET['msg']); ?></div>
  <?php endif; ?>
</div>


<script>
  window.onload = function () {
    const container = document.querySelector('.video-container');
    const placeholder = document.getElementById('placeholder');

    const stream = document.createElement('img');
    stream.id = 'stream';
    stream.src = "http://192.168.86.204:8080/0/stream";
    stream.alt = "Live Stream";
    stream.style.display = "none";
    stream.style.width = "100%";
    stream.style.height = "auto";

    stream.onload = function () {
      placeholder.style.display = 'none';
      stream.style.display = 'block';
    };

    container.appendChild(stream);
  };
</script>

<script>
  // Function to show status messages at bottom, fading after 5 seconds
  function showStatusMessage(message, success=true) {
    const statusArea = document.getElementById('status-area');
    statusArea.textContent = message;
    statusArea.style.color = success ? '#2e7d32' : '#d32f2f'; // green or red
    statusArea.style.backgroundColor = success ? '#e8f5e9' : '#ffebee';
    statusArea.style.padding = '10px 20px';
    statusArea.style.borderRadius = '5px';
    statusArea.style.fontWeight = 'bold';
    statusArea.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
    statusArea.style.textAlign = 'center';

    // Clear message after 5 seconds
    clearTimeout(window.statusTimeout);
    window.statusTimeout = setTimeout(() => {
      statusArea.textContent = '';
      statusArea.style.padding = '0';
      statusArea.style.backgroundColor = 'transparent';
      statusArea.style.boxShadow = 'none';
    }, 5000);
  }

  // Attach AJAX handlers to all forms with class action-form
  document.querySelectorAll('form.action-form').forEach(form => {
    form.querySelector('button').addEventListener('click', () => {
      const actionUrl = form.getAttribute('data-action');

      fetch(actionUrl, { method: 'POST' })
        .then(response => response.text())
        .then(text => {
          // Display success message or raw output from PHP script
          showStatusMessage(text || 'Command executed.');
        })
        .catch(err => {
          showStatusMessage('Error executing command.', false);
          console.error(err);
        });
    });
  });
</script>



</body>
</html>

