<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8" />
		<title>SKATECASH</title>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta content="width=device-width, initial-scale=1" name="viewport" />
		<!-- BEGIN GLOBAL MANDATORY STYLES -->
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/plugins/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css" rel="stylesheet" type="text/css" />
		<!-- END GLOBAL MANDATORY STYLES -->
		<!-- BEGIN PAGE LEVEL PLUGINS -->
		<link href="<? echo base_url(); ?>assets/global/plugins/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/plugins/select2/css/select2-bootstrap.min.css" rel="stylesheet" type="text/css" />
		<!-- END PAGE LEVEL PLUGINS -->
		<!-- BEGIN THEME GLOBAL STYLES -->
		<link href="<? echo base_url(); ?>assets/global/css/components.min.css" rel="stylesheet" id="style_components" type="text/css" />
		<link href="<? echo base_url(); ?>assets/global/css/plugins.min.css" rel="stylesheet" type="text/css" />
		<!-- END THEME GLOBAL STYLES -->
		<!-- BEGIN PAGE LEVEL STYLES -->
		<link href="<? echo base_url(); ?>assets/pages/css/login-4.min.css" rel="stylesheet" type="text/css" />
		<!-- END PAGE LEVEL STYLES -->
		<!-- BEGIN THEME LAYOUT STYLES -->
		<!-- END THEME LAYOUT STYLES -->
		<link rel="shortcut icon" href="<? echo base_url() ?>assets/img/icon.png" /> </head>
	<!-- END HEAD -->

	<body class=" login">
	<script type="text/javascript">var base_url = '<? echo base_url() ?>';</script>
		<div class="logo">
			<h2 class="text-center font-blue">Credit Cash</h2>
		</div>
		<!-- BEGIN LOGIN -->
		<div class="content">
			<!-- BEGIN LOGIN FORM -->
			<form action="javascript:;" id="form_login" class="login-form form" method="POST" role="form" autocomplete="off">
				
				<div class="alert alert-danger text-center" id="alert_error" style="display: none"><strong>Error!</strong> Datos Incorrectos</div>
				<div class="alert alert-success text-center" id="alert_ok" style="display: none"><strong>Redireccionando al sistema</div>
				<div class="alert alert-warning text-center" id="alert_load" style="display: none"><strong>Validando... <i class="fa fa-spinner fa-spin"></i></div>
				<div class="form-group"><div class="input-group">
					<div class="input-group-addon"><i class="fa fa-user"></i></div>
					<input type="text" id="user" class="form-control" required="true" autocomplete="off">
				</div></div>
				<div class="form-group"><div class="input-group">
					<div class="input-group-addon"><i class="fa fa-key"></i></div>
					<input type="password" id="pass" class="form-control" required="true" autocomplete="off">
				</div></div>
				<button type="submit" id="pass" class="btn btn-primary btn-solid">Ingresar</button>
			</form>
		</div>
		<!-- END LOGIN -->
		<!-- BEGIN COPYRIGHT -->
		<div class="copyright"> 2017 &copy; Credits Cash. </div>
		<script src="<? echo base_url(); ?>assets/js/login.js?<? echo strtotime(date('Y-m-d H:i:s')); ?>" type="text/javascript" charset="utf-8" async defer></script>
		<!-- END COPYRIGHT -->
		<!--[if lt IE 9]>
<script src="<? echo base_url(); ?>assets/global/plugins/respond.min.js"></script>
<script src="<? echo base_url(); ?>assets/global/plugins/excanvas.min.js"></script> 
<script src="<? echo base_url(); ?>assets/global/plugins/ie8.fix.min.js"></script> 
<![endif]-->
		<!-- BEGIN CORE PLUGINS -->
		<script src="<? echo base_url(); ?>assets/global/plugins/jquery.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/js.cookie.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/jquery.blockui.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/bootstrap-switch/js/bootstrap-switch.min.js" type="text/javascript"></script>
		<!-- END CORE PLUGINS -->
		<!-- BEGIN PAGE LEVEL PLUGINS -->
		<script src="<? echo base_url(); ?>assets/global/plugins/jquery-validation/js/jquery.validate.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/jquery-validation/js/additional-methods.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/select2/js/select2.full.min.js" type="text/javascript"></script>
		<script src="<? echo base_url(); ?>assets/global/plugins/backstretch/jquery.backstretch.min.js" type="text/javascript"></script>
		<!-- END PAGE LEVEL PLUGINS -->
		<!-- BEGIN THEME GLOBAL SCRIPTS -->
		<script src="<? echo base_url(); ?>assets/global/scripts/app.min.js" type="text/javascript"></script>
		<!-- END THEME GLOBAL SCRIPTS -->
		<!-- BEGIN PAGE LEVEL SCRIPTS -->
		<script src="<? echo base_url(); ?>assets/pages/scripts/login-4.min.js" type="text/javascript"></script>
		<!-- END PAGE LEVEL SCRIPTS -->
		<!-- BEGIN THEME LAYOUT SCRIPTS -->
		<!-- END THEME LAYOUT SCRIPTS -->
	</body>

</html>