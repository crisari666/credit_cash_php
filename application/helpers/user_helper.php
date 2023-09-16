<?php 
/**
 * Function Name
 *
 * Function description
 *
 * @access	public
 * @param	type	name
 * @return	type	
 */
 
if (! function_exists('selected'))
{
	function selected($a,$b){
		if($a==$b){
			return 'selected="selected"';
		}else {
			return '';
		}
	}
}
 ?>