<?php
$documento_id = '';
if (!empty($cliente) && isset($cliente->documento_id)) {
	$documento_id = $cliente->documento_id;
}
$location_link = isset($card->location_link) ? trim($card->location_link) : '';
$is_admin = isset($_SESSION['data_user']) && $_SESSION['data_user']->level === 'admin';
?>
<div class="col-md-6 col-xs-12">
	<h4 class="bold" style="margin-top:0;">Cliente</h4>
	<ul class="list-group" id="inputs">
		<li class="list-group-item hidden-sm" id="edit" data-val="nombre"> <b>Nombre: </b> <span id="val"><? echo htmlspecialchars($card->nombre); ?></span></li>
		<li class="list-group-item hidden-sm" id="edit" data-val="documento_id"> <b>Documento: </b> <span id="val"><? echo htmlspecialchars($documento_id); ?></span></li>
		<li class="list-group-item hidden-sm" id="edit" data-val="direccion"> <b>Direccion: </b> <span id="val"><? echo htmlspecialchars($card->direccion); ?></span></li>
		<li class="list-group-item hidden-sm" id="edit" data-val="tel"> <b>Telefono: </b> <a href="tel:<? echo htmlspecialchars($card->tel); ?>"> <span id="val"><? echo htmlspecialchars($card->tel); ?></span></a></li>
		<li class="list-group-item hidden-xs hidden-sm" id="edit" data-val="ocupacion"> <b>Ocupacion: </b> <span id="val"><? echo htmlspecialchars($card->ocupacion); ?></span></li>
		<li class="list-group-item" id="userPos" data-val="latLng">
			<b>Ubicacion: </b>
			<span style="display:inline-flex; gap:8px; flex-wrap:wrap; align-items:center; margin-left:4px;">
				<?php if ($location_link !== ''): ?>
					<a id="btnOpenLocationLink" class="btn btn-success btn-xs" href="<? echo htmlspecialchars($location_link, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" title="Abrir ubicacion">
						Abrir ubicacion <i class="fa fa-external-link" aria-hidden="true"></i>
					</a>
				<?php else: ?>
					<a id="btnOpenLocationLink" class="btn btn-success btn-xs" href="#" target="_blank" rel="noopener noreferrer" title="Abrir ubicacion" style="display:none;">
						Abrir ubicacion <i class="fa fa-external-link" aria-hidden="true"></i>
					</a>
				<?php endif ?>
				<button type="button" id="showModalCardPosition" class="btn btn-info btn-xs" data-lat="<?echo $card->lat?>" data-lng="<?echo $card->lng?>" aria-label="Ver mapa">
					Mapa <i class="fa fa-map-marker" aria-hidden="true"></i>
				</button>
				<?php if ($is_admin): ?>
				<button type="button" id="btnEditLocationLink" class="btn btn-default btn-xs" aria-label="Editar link de ubicacion" data-toggle="modal" data-target="#modalEditLocationLink">
					Editar link <i class="fa fa-pencil" aria-hidden="true"></i>
				</button>
				<?php endif ?>
				<button type="button" id="btnShowCardPhotos" class="btn btn-warning btn-xs" aria-label="Ver fotos del cliente" data-toggle="modal" data-target="#modalCardPhotos">
					Fotos <i class="fa fa-image" aria-hidden="true"></i>
					<span class="badge" id="fotosCountBadge" <?php if ($fotos_count === 0): ?>style="display:none;"<?php endif ?>><? echo $fotos_count; ?></span>
				</button>
			</span>
			<input type="hidden" id="cardLocationLink" value="<? echo htmlspecialchars($location_link, ENT_QUOTES, 'UTF-8'); ?>">
		</li>
	</ul>
</div>
