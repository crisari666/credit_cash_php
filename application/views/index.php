<!DOCTYPE html>
<!-- 
Template Name: Metronic - Responsive Admin Dashboard Template build with Twitter Bootstrap 3.3.7
Version: 4.7
Author: KeenThemes
Website: http://www.keenthemes.com/
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
Purchase: http://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes
Renew Support: http://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes
License: You must have a valid license purchased only from themeforest(the above link) in order to legally use the theme for your project.
-->
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="es">
	<!--<![endif]-->
	<!-- BEGIN HEAD -->

	<head>
		<meta charset="utf-8" />
		<title>Credit Cash</title>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta content="width=device-width, initial-scale=1" name="viewport" />
		<meta content="Credito Ya "
			name="description" />
		<meta content="" name="author" />
		<!-- BEGIN GLOBAL MANDATORY STYLES -->
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/plugins/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css" rel="stylesheet" type="text/css" />
		<!-- END GLOBAL MANDATORY STYLES -->
		<!-- BEGIN THEME GLOBAL STYLES -->
		<link href="<? echo base_url(); ?>assets/global/css/components.min.css" rel="stylesheet" id="style_components" type="text/css" />
		<!-- END THEME GLOBAL STYLES -->
		<!-- BEGIN THEME LAYOUT STYLES -->

		<link href="<?= base_url(); ?>assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/layouts/layout3/css/layout.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/layouts/layout3/css/themes/default.min.css" rel="stylesheet" type="text/css" id="style_color" />
		<link href="<? echo base_url(); ?>assets/js/jquery/jquery-ui.min.css" rel="stylesheet" type="text/css" />
		<script src="<? echo base_url(); ?>assets/global/plugins/jquery.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/js/jquery/jquery-ui.min.js" type="text/javascript"></script>
		<script src="<? echo base_url() ?>assets/js/jquery.number.min.js" type="text/javascript"></script>
		<link href="<? echo base_url(); ?>assets/layouts/layout3/css/custom.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/css/styles.css?<? echo strtotime(date('Y-m-d H:i:s')); ?>" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/css/app_drawer.css?<? echo strtotime(date('Y-m-d H:i:s')); ?>" rel="stylesheet" type="text/css" />
		<!-- END THEME LAYOUT STYLES -->
		<link rel="shortcut icon" href="<? echo base_url() ?>assets/img/icon.png" /> </head>
	<!-- END HEAD -->

	<body class="page-container-bg-solid">
	<script type="text/javascript">var base_url = '<? echo base_url(); ?>'; var level = '<? echo $_SESSION['data_user']->level; ?>' </script>
		<div class="page-wrapper">
			<?php include __DIR__.'/menu.php'; ?>
			<div class="page-wrapper-row full-height">
				<div class="page-wrapper-middle">
					<!-- BEGIN CONTAINER -->
					<div class="page-container">
						<!-- BEGIN CONTENT -->
						<div class="page-content-wrapper">
							<!-- BEGIN CONTENT BODY -->
							<!-- BEGIN PAGE HEAD-->
							<div class="page-head">
								<div class="container">
									<!-- BEGIN PAGE TITLE -->
									<div class="page-title text-uppercase">
										<h1><? echo $title; ?> </h1>
									</div>
								</div>
							</div>
							<!-- END PAGE HEAD-->
							<!-- BEGIN PAGE CONTENT BODY -->
							<div class="page-content">
								<div class="container">
									<!-- BEGIN PAGE BREADCRUMBS -->
									<? include __DIR__.'/admin/'.$vista.'.php'; ?>

									<!-- END PAGE CONTENT INNER -->
								</div>
							</div>
							<!-- END PAGE CONTENT BODY -->
							<!-- END CONTENT BODY -->
						</div>
						<!-- END CONTENT -->
					</div>
					<!-- END CONTAINER -->
				</div>
			</div>
			<?php include __DIR__.'/footer.php'; ?>
		</div>
		<!-- BEGIN QUICK NAV -->
		<!-- END QUICK NAV -->
		<!--[if lt IE 9]>
<script src="<? echo base_url(); ?>assets/global/plugins/respond.min.js"></script>
<script src="<? echo base_url(); ?>assets/global/plugins/excanvas.min.js"></script> 
<script src="<? echo base_url(); ?>assets/global/plugins/ie8.fix.min.js"></script> 
<![endif]-->
		<!-- BEGIN CORE PLUGINS -->
		
		<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/js.cookie.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/jquery.blockui.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap-switch/js/bootstrap-switch.min.js" type="text/javascript"></script>
		<!-- END CORE PLUGINS -->
		<!-- BEGIN THEME GLOBAL SCRIPTS -->
		<script src="<? echo base_url(); ?>assets/global/scripts/app.min.js" type="text/javascript"></script>
		<!-- END THEME GLOBAL SCRIPTS -->
		<!-- BEGIN THEME LAYOUT SCRIPTS -->
		<script src="<? echo base_url(); ?>assets/layouts/layout3/scripts/layout.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/js/app_drawer.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
		<!-- END THEME LAYOUT SCRIPTS -->
		<?php if (isset($_SESSION['data_user']) && $_SESSION['data_user']->level === 'ventor'): ?>
			<?php include __DIR__.'/admin/components/location_required_modal.php'; ?>
			<script src="<? echo base_url(); ?>assets/js/location_tracker.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript"></script>
		<?php endif; ?>
	</body>

</html>