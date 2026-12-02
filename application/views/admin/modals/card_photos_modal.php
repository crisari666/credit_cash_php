<!-- Modal fotos cliente -->
<div class="modal fade" id="modalCardPhotos" tabindex="-1" role="dialog" aria-labelledby="modalCardPhotosLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalCardPhotosLabel">Fotos del cliente</h4>
      </div>
      <div class="modal-body">
        <div id="cardPhotosEmpty" class="text-center" style="padding:16px 8px;">
          <p>Aun no hay fotos de este cliente.</p>
          <p class="text-muted">Sube una imagen para que el ventor pueda identificarlo.</p>
        </div>
        <div id="cardPhotosGallery" class="row" style="display:none;"></div>
        <hr>
        <div class="form-group">
          <label class="control-label bold" for="manage_fotos">Agregar fotos</label>
          <input type="file" id="manage_fotos" class="form-control" accept="image/*" multiple aria-describedby="manage_fotos_help">
          <span id="manage_fotos_help" class="help-block">Hasta 5 en total. Se comprimen a 1024px.</span>
        </div>
        <div id="manageFotosAlert" class="alert" style="display:none;" role="alert"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        <button type="button" id="btnUploadCardFotos" class="btn btn-primary">
          Subir fotos <i class="fa fa-upload" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </div>
</div>
