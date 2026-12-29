<?php
$nomeEscola = $fantasia ?? 'Escola';
$iniciais   = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $nomeEscola), 0, 2)) ?: 'EM';
$dadosLayout = [
	'nomeEscola' => $nomeEscola,
	'iniciais'   => $iniciais,
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#1a1033">
	<link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon.ico') ?>">
	<link rel="apple-touch-icon" href="<?= base_url('assets/images/favicon.ico') ?>">
	<title><?= esc($titulo ?? 'Universo EMME+') ?> | Cockpit da Escola</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<link rel="stylesheet" href="<?= base_url('assets/universo_emme/css/cockpit.css') ?>">
	<?= $this->renderSection('styles') ?>
</head>
<body>
	<div class="app">
		<?= view('universo_emme/layout/sidebar', $dadosLayout) ?>
		<?= view('universo_emme/layout/header', $dadosLayout) ?>
		<main class="main" id="cockpit">
			<?= $this->renderSection('content') ?>
		</main>
		<div class="toast" id="toast" role="status" aria-live="polite"></div>
	</div>
	<script src="<?= base_url('assets/universo_emme/js/cockpit.js') ?>"></script>
	<?= $this->renderSection('scripts') ?>
</body>
</html>