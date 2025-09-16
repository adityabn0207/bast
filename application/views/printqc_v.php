<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="icon" type="image/png" href="<?php echo base_url('assets/image/logo_PST_1.png'); ?>">
<title>Manifest_QC Script</title>
</head>

<body onload="myFunction()">
<p><b> II. QC Script</b></p>
<table style="width:989px; table-layout: fixed" border="1">
  <tr>
    <th style="width:50px" scope="col">NO.</th>
    <th style="width:580px" scope="col">Item</th>
    <th scope="col">File Location</th>
  </tr>
  <?php
    $i=1;
    foreach ($data as $key) {
  ?>
  <tr>
    <td align="center"><?php echo $i; ?></td>
    <td style="word-wrap: break-word"><?php echo $key -> filename ?></td>
    <td style="word-wrap: break-word"><?php echo $data[0] -> path ?></td>
  </tr>
  <?php
    $i++;
    }
  ?>
  <!-- <tr>
    <td colspan="3"><b>Lokasi File: <?php echo $data[0] -> path ?></b></td>
  </tr> -->
</table>
<div>
	<br/>
</div>
<div class="footer">
	<table width="989" height="121" border="1">
  <tr>
    <th rowspan="2" scope="col" align="left" valign="top" width="329">NOTE:</th>
    <th width="329" height="27" align="center" scope="col">FQCP</th>
    <th scope="col" width="329" align="center">SITC</th>
  </tr>
  <tr height="69">
    <td>
    	<table width="329" height="69" border="0">
          <tr>
            <td width="11" align="left" valign="top"><b>2</b></td>
            <td width="308" align="center" valign="bottom">(...........................................)</td>
          </tr>
        </table>
    </td>
    <td>
    	<table width="329" height="69" border="0">
          <tr>
            <td width="11" align="left" valign="top"><b>1</b></td>
            <td width="308" align="center" valign="bottom">(...........................................)</td>
          </tr>
        </table>
    </td>
  </tr>
</table>
<table width="989" border="0">
  <tr>
    <td align="left">
    	<b>
        	
        </b>
    </td>
  </tr>
  <tr>
    <td align="center">
    	<b>
        	2 of 2
        </b>
    </td>
  </tr>
</table>


</div>

<style>
      .footer {
          position: fixed;
          left: 0;
          bottom: 10%;
          width: 100%;
          height: 60px;
          text-align: center;
          color: black;
      }
</style>

<script type="text/javascript">
    function myFunction() 
    {
      window.print();
    }
</script>

</body>
</html>
