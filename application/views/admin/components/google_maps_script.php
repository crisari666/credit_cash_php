<?php
if (!isset($google_maps_key) || $google_maps_key === '') {
	if (is_file(FCPATH.'env.php')) {
		include FCPATH.'env.php';
	}
	$google_maps_key = isset($ENV_GOOGLE_MAPS_KEY) ? trim((string)$ENV_GOOGLE_MAPS_KEY) : '';
}
if ($google_maps_key === ''): ?>
<script type="text/javascript">
	console.warn('Configura $ENV_GOOGLE_MAPS_KEY en env.php para el mapa de Google');
</script>
<?php else: ?>
<script src="https://maps.googleapis.com/maps/api/js?key=<? echo rawurlencode($google_maps_key); ?>&v=weekly" defer></script>
<?php endif; ?>
