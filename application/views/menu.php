<? $level = $_SESSION['data_user']->level; ?>
<div class="page-wrapper-row">
	<div class="page-wrapper-top">
		<!-- BEGIN HEADER -->
		<div class="page-header">
			<!-- BEGIN HEADER MENU -->
			<div class="page-header-top">
				<div class="container hidden-xs hidden-sm hidden-md .visible-lg-*">
					<!-- BEGIN LOGO -->
					<div class="page-logo">
						<a href="<? echo base_url(); ?>">
							<?php if ($level == 'admin'): ?>
								<h3>Administrador</h3>
							<?php else: ?>
								<h3>Bienvenido <? echo $_SESSION['data_user']->user; ?></h3>
							<?php endif ?>
						</a>
					</div>
					<!-- END LOGO -->
					<!-- BEGIN RESPONSIVE MENU TOGGLER -->
					<a href="javascript:;" class="menu-toggler"></a>
					<!-- END RESPONSIVE MENU TOGGLER -->
					<!-- BEGIN TOP NAVIGATION MENU -->
					<div class="top-menu">
						<ul class="nav navbar-nav pull-right">
							<!-- BEGIN NOTIFICATION DROPDOWN -->
							<!-- DOC: Apply "dropdown-hoverable" class after "dropdown" and remove data-toggle="dropdown" data-hover="dropdown" data-close-others="true" attributes to enable hover dropdown mode -->
							<!-- DOC: Remove "dropdown-hoverable" and add data-toggle="dropdown" data-hover="dropdown" data-close-others="true" attributes to the below A element with dropdown-toggle class -->
							
							<!-- END INBOX DROPDOWN -->
							<!-- BEGIN USER LOGIN DROPDOWN -->
							<!-- END USER LOGIN DROPDOWN -->
							<!-- BEGIN QUICK SIDEBAR TOGGLER -->
							<!-- END QUICK SIDEBAR TOGGLER -->
						</ul>
					</div>
					<!-- END TOP NAVIGATION MENU -->
				</div>
			</div>
			<div class="page-header-menu hidden-xs hidden-sm hidden-md .visible-lg-*">
				<div class="container">
					<!-- DOC: Apply "hor-menu-light" class after the "hor-menu" class below to have a horizontal menu with white background -->
					<!-- DOC: Remove data-hover="dropdown" and data-close-others="true" attributes below to disable the dropdown opening on mouse hover -->
					<div class="hor-menu">
						<ul class="nav navbar-nav">
							<?php if ($level == 'admin'): ?>
							<li class="menu-dropdown classic-menu-dropdown ">
								<a href="javascript:;"><i class="fa fa-user"></i> Usuarios
									<span class="arrow"></span>
								</a>
								<ul class="dropdown-menu pull-left">
									<li class=" ">
										<a href="<? echo base_url().$level; ?>/add_user" class="nav-link"><i class="fa fa-user-plus"></i> Añadir Funcionario</a>
									</li>
									<li class=" ">
										<a href="<? echo base_url().$level; ?>/list_ventors" class="nav-link"><i class="fa fa-list-ol"></i> Lista Funcionarios</a>
									</li>
									<li class=" ">
										<a href="<? echo base_url().$level; ?>/add_customer" class="nav-link"><i class="fa fa-user"></i> Añadir Cliente</a>
									</li>
									<li class=" ">
										<a href="<? echo base_url().$level; ?>/list_borrowers" class="nav-link"><i class="fa fa-users"></i> Lista Clientes</a>
									</li>
								</ul>
							</li>
							<li class="menu-dropdown classic-menu-dropdown">
								<a href="<? echo base_url(); ?>admin/periodos" class="nav-link"><i class="fa fa-calendar"></i> Cortes</a>
							</li>
							<li class="menu-dropdown classic-menu-dropdown ">
								<a href="javascript:;"><i class="fa fa-trophy"></i> Metas
									<span class="arrow"></span>
								</a>
								<ul class="dropdown-menu pull-left">
									<li><a href="<? echo base_url(); ?>admin/metas" class="nav-link"><i class="fa fa-cog"></i> Configurar</a></li>
									<li><a href="<? echo base_url(); ?>admin/metas_progreso" class="nav-link"><i class="fa fa-line-chart"></i> Progreso</a></li>
								</ul>
							</li>
							<li class="menu-dropdown classic-menu-dropdown">
								<a href="<? echo base_url(); ?>admin/ubicaciones" class="nav-link"><i class="fa fa-map-marker"></i> GPS</a>
							</li>
							<?php endif ?>
							<li class="menu-dropdown classic-menu-dropdown">
								<a href="<? echo base_url().$level; ?>/add_card" class="nav-link"><i class="fa fa-calendar-plus-o"></i> Nueva Tarjeta</a>
							</li>
							<?php if ($level == 'ventor'): ?>
							<li class="menu-dropdown classic-menu-dropdown">
								<a href="<? echo base_url().$level; ?>/lista_tarjetas" class="nav-link"><i class="fa fa-list-alt"></i> Lista</a>
							</li>
							<li class="menu-dropdown classic-menu-dropdown">
								<a href="<? echo base_url().$level; ?>/prestamos" class="nav-link"><i class="fa fa-bar-chart"></i> Prestamos</a>
							</li>
							<li class="menu-dropdown classic-menu-dropdown">
								<a href="<? echo base_url().$level; ?>/gastos" class="nav-link"><i class="fa fa-book"></i> Gastos</a>
							</li>
							<li class="menu-dropdown classic-menu-dropdown">
								<a href="<? echo base_url().$level; ?>/cuadre" class="nav-link"><i class="fa fa-calculator"></i> Cuadre caja</a>
							</li>
							<li class="menu-dropdown classic-menu-dropdown">
								<a href="<? echo base_url(); ?>ventor/lista_tarjetas?metas=1" class="nav-link js-open-metas"><i class="fa fa-trophy"></i> Mis metas</a>
							</li>
							<?php endif ?>
							<li class="menu-dropdown">
								<a href="<? echo base_url() ?>login/logout"> <i class="fa fa-sign-out"></i> SALIR
									<span class="arrow"></span>
								</a>
							</li>
						</ul>
					</div>
					<!-- END MEGA MENU -->
				</div>
			</div>
			<!-- END HEADER MENU -->
			<!-- Mobile app bar + left drawer -->
			<header class="cc-appbar hidden-lg" role="banner">
				<button type="button" class="cc-appbar-toggle" id="cc_drawer_toggle" aria-label="Abrir menu" aria-controls="cc_drawer" aria-expanded="false">
					<span class="cc-hamburger" aria-hidden="true">
						<span></span><span></span><span></span>
					</span>
				</button>
				<div class="cc-appbar-title">
					<?php if ($level == 'admin'): ?>
						Administrador
					<?php else: ?>
						<? echo htmlspecialchars($_SESSION['data_user']->user); ?>
					<?php endif ?>
				</div>
				<a href="<? echo base_url(); ?>login/logout" class="cc-appbar-exit" title="Salir" aria-label="Salir">
					<i class="fa fa-sign-out" aria-hidden="true"></i>
				</a>
			</header>
			<div class="cc-drawer-scrim" id="cc_drawer_scrim" hidden></div>
			<nav class="cc-drawer" id="cc_drawer" aria-hidden="true" aria-label="Menu principal">
				<div class="cc-drawer-header">
					<span class="cc-drawer-brand">Credit Cash</span>
					<button type="button" class="cc-drawer-close" id="cc_drawer_close" aria-label="Cerrar menu">
						<i class="fa fa-times" aria-hidden="true"></i>
					</button>
				</div>
				<ul class="cc-drawer-nav">
					<?php if ($level == 'admin'): ?>
					<li class="cc-drawer-section">Usuarios</li>
					<li><a href="<? echo base_url().$level; ?>/add_user"><i class="fa fa-user-plus" aria-hidden="true"></i> Añadir Funcionario</a></li>
					<li><a href="<? echo base_url().$level; ?>/list_ventors"><i class="fa fa-list-ol" aria-hidden="true"></i> Lista Funcionarios</a></li>
					<li><a href="<? echo base_url().$level; ?>/add_customer"><i class="fa fa-user" aria-hidden="true"></i> Añadir Cliente</a></li>
					<li><a href="<? echo base_url().$level; ?>/list_borrowers"><i class="fa fa-users" aria-hidden="true"></i> Lista Clientes</a></li>
					<li class="cc-drawer-section">Operacion</li>
					<li><a href="<? echo base_url(); ?>admin/periodos"><i class="fa fa-calendar" aria-hidden="true"></i> Cortes</a></li>
					<li><a href="<? echo base_url(); ?>admin/metas"><i class="fa fa-cog" aria-hidden="true"></i> Metas · Configurar</a></li>
					<li><a href="<? echo base_url(); ?>admin/metas_progreso"><i class="fa fa-line-chart" aria-hidden="true"></i> Metas · Progreso</a></li>
					<li><a href="<? echo base_url(); ?>admin/ubicaciones"><i class="fa fa-map-marker" aria-hidden="true"></i> GPS</a></li>
					<li><a href="<? echo base_url().$level; ?>/add_card"><i class="fa fa-plus" aria-hidden="true"></i> Nueva Tarjeta</a></li>
					<li><a href="<? echo base_url().$level; ?>/lista_tarjetas"><i class="fa fa-list" aria-hidden="true"></i> Lista</a></li>
					<?php endif ?>
					<?php if ($level == 'ventor'): ?>
					<li class="cc-drawer-section">Trabajo</li>
					<li><a href="<? echo base_url().$level; ?>/lista_tarjetas"><i class="fa fa-list" aria-hidden="true"></i> Lista</a></li>
					<li><a href="<? echo base_url().$level; ?>/add_card"><i class="fa fa-plus" aria-hidden="true"></i> Nueva Tarjeta</a></li>
					<li><a href="<? echo base_url().$level; ?>/prestamos"><i class="fa fa-bar-chart" aria-hidden="true"></i> Prestamos</a></li>
					<li><a href="<? echo base_url().$level; ?>/gastos"><i class="fa fa-book" aria-hidden="true"></i> Gastos</a></li>
					<li><a href="<? echo base_url().$level; ?>/cuadre"><i class="fa fa-calculator" aria-hidden="true"></i> Cuadre caja</a></li>
					<li><a href="<? echo base_url(); ?>ventor/lista_tarjetas?metas=1" class="js-open-metas"><i class="fa fa-trophy" aria-hidden="true"></i> Mis metas</a></li>
					<?php endif ?>
					<li class="cc-drawer-section">Cuenta</li>
					<li><a href="<? echo base_url(); ?>login/logout" class="cc-drawer-exit"><i class="fa fa-sign-out" aria-hidden="true"></i> Salir</a></li>
				</ul>
			</nav>
		</div>
		<!-- END HEADER -->
	</div>
</div>
<script type="text/javascript">
	var menu = $('#hor-menu').find('.nav').clone();
	var id_user = <? echo $_SESSION['data_user']->id; ?>;
	var level = '<? echo $_SESSION['data_user']->level; ?>';
	if(level != 'admin')	{
		$(function(){
			load_view();
			open_card();
			close_card();
		});
	}
	function load_view(){
		$('body').on('click','.nav-link[data-url]',function(event){
			event.preventDefault();
			console.log(666);
			var view = $(this).attr('data-url');
			var content = $('.content_view#'+view);
			var reload = parseInt($(content).data('reload'));
			var datos = {view: view};
			//console.log(reload);
			$('.content_view').hide(0);
			if(reload==1){
				$.ajax({
					url: base_url+'ajax/load_view',
					type: 'POST',
					dataType: 'html',
					data: datos,
					beforeSend: function(){
						if(reload==1){
							$(content).show(0);
							$(content).html('<i class="fa fa-spin fa-spinner"></i>');
						}
					},
					success: function(r){
					    //console.log(r);
						//$(content).html(666);
						if(reload == 1){
							$(content).html(r);
						}
					},
					error: function(xhr, status, error){
					    console.log(xhr.responseText);
					},
				});
			}else{
				$(content).show(150);
			}
		});
	}
	function open_card(){
		$('body').on('click','[id="link_card"]',function(e){
			e.preventDefault();
			var tr = $(this).closest('tr');
			var id = $(tr).attr('data-id');
			var tr_ = '<tr id="card"><td colspan="7"><i class="fa fa-spin fa-spinner"></i></td><td></td></tr>';
			if($(tr).next('#card').length == 0){
				$.ajax({
					url: base_url+'ajax/load_card/'+id,
					type: 'POST',
					dataType: 'html',
					beforeSend: function(){
						$(tr_).insertAfter($(tr));
					},
					success: function(r){

						$(tr).next('#card').find('td').eq(0).html(r);
					},
					error: function(xhr, status, error){
					    console.log(xhr.responseText);
					},
				});
			}
		});
	}
	function close_card(){
		$('body').on('click','[id="remove_card"]',function(){
			var tr = $(this).closest('tr');
			$(tr).slideUp(150,function(event){
				$(tr).remove();
			});
		});
	}
</script>


