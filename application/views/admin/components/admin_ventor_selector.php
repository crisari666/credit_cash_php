<?php
if (empty($show_admin_ventor_selector) || empty($ventors)) {
	return;
}
$id_ventor = isset($id_ventor) ? (int)$id_ventor : 0;
$admin_action = isset($admin_action) ? preg_replace('/[^a-z0-9_]/', '', (string)$admin_action) : '';
if ($admin_action === '') {
	return;
}
?>
<div class="form-group" style="margin-bottom:0;">
	<label for="admin_ventor_select">Funcionario</label>
	<select id="admin_ventor_select" class="form-control" data-action="<? echo htmlspecialchars($admin_action, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Seleccionar funcionario">
		<?php foreach ($ventors as $v): ?>
		<option value="<? echo (int)$v->id; ?>" <? echo ((int)$v->id === $id_ventor) ? 'selected' : ''; ?>><? echo htmlspecialchars($v->user); ?></option>
		<?php endforeach; ?>
	</select>
</div>
<script src="<? echo base_url(); ?>assets/js/admin_ventor_selector.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
