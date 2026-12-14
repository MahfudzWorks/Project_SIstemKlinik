<?php
$pageTitle = $pageTitle ?? 'Sistem Informasi Klinik';
?>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
  <?= htmlspecialchars($pageTitle) ?> - Sistem Informasi Klinik
</title>

<script src="https://cdn.tailwindcss.com"></script>

<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
        }
      }
    }
  }
</script>

<style>
  html {
    scroll-behavior: smooth;
  }

  body {
    font-family: Inter, ui-sans-serif, system-ui, sans-serif;
  }

  ::selection {
    background: #000;
    color: #fff;
  }
</style>