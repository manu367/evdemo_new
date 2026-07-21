<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?=siteTitle?></title>
<style type="text/css">
<!--
.style1 {
	color: #333333;
	font-family: Geneva, Arial, Helvetica, sans-serif;
}
.style2 {
	color: #999966;
	font-family: "Courier New", Courier, monospace;
}
body {
	background-color: #FFFFFF;
}
.style4 {color: #FFFFFF}
.style5 {font-size: 12px; font-family: Geneva, Arial, Helvetica, sans-serif;}
.style6 {color: #000066}
.style7 {color: #000033}
-->
</style>
<body topmargin="0" leftmargin="0">
<table width="100%"  border="0" cellpadding="0" cellspacing="0" >
  <tr>
    <td><table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
          <td width="18%" height="81" valign="top" bgcolor="#FFFFFF"><img src="../images/logo.jpg" />&nbsp;</td>
          <td width="46%" valign="top" bgcolor="#FFFFFF" ><p>&nbsp;</p>
          <marquee><p class="style2 style4">Welcome to Customer Relationship Management </p>
          </marquee></td>
          <td width="36%" valign="top" bgcolor="#FFFFFF" ><div align="right" class="Head" style="padding-top:0px">
            <h5><span class="style1"><img src="images/user.jpg" width="39" height="39" /> <span class="style6">Welcome | 
              <?=$_SESSION['uname']?>
              </span></span><span class="style6">&nbsp;&nbsp;</span></h5>
          </div>
          <div align="right" class="Head style2 style7" style="padding-top:1px"><span class="style5">
		    <?=$_SESSION['address'].",".$_SESSION['city']?>
          </span>&nbsp;          </div></td>
      </tr>
    </table></td>
  </tr>
