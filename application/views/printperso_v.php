<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="icon" type="image/png" href="<?php echo base_url('assets/image/logo_PST_1.png'); ?>">
<title>Manifest_Perso Script</title>
</head>

<body onload="myFunction()">
<table width="989" height="230" border="1" bgcolor="#000000">
  <tr>
    <td width="260" height="85" bgcolor="#FFFFFF"><img src="<?php echo base_url('assets/image/LOGO PG NEW PST-logo.png'); ?>" width="248" height="61" alt="pst" /></td>
    <td width="713" bgcolor="#FFFFFF">
    <div style="text-align:center"><u>
    <h1>IT-CELLULAR</h1>
    <h2>HANDOVER PERSO AND QC SCRIPTS</h2>
    </u>
    </div>
    </td>
  </tr>
  <tr>
    <td height="137" align="center" style="vertical-align: top" bgcolor="#FFFFFF">
				<br/>
				<table width="200" border="1" bgcolor="#000000">
					<tr>
						<td align="center" bgcolor="#FFFFFF"><b>F-ITC-09-B-R03-210725</b></td>
					</tr>
				</table>

    </td>
    <td align="left" bgcolor="#FFFFFF">
      	<table width="699" border="0">
					<tr>
            <td width="207"><b>BAST No</b></td>
            <td width="10">:</td>
            <td width="469">
                <table width="325" border="0">
                  <tr>
                    <td>
                    	<b><u>ITC/BAST-SPQ/
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        /
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        /
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        </u></b>
                    </td>
                  </tr>
                </table>
            </td>
          </tr>
          <tr>
            <td><b>Date</b></td>
            <td>:</td>
            <td>
            	<table width="200" border="0">
             	 <tr>
                	<td width="70">
                    <table width="63" border="1">
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                    </table>
				    </td>
                <td width="10">/</td>
                <td width="70">
                	<table width="63" border="1">
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                    </table>
                </td>
                <td width="10">/</td>
                <td width="70">
                	<table width="63" border="1">
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                    </table>
                </td>
              </tr>
            </table>

            </td>
          </tr>
          <tr>
            <td><b>BAPUAT No</b></td>
            <td>:</td>
            <td>
            	<table width="325" border="0">
                  <tr>
                    <td>
                    	_____________________________________
                    </td>
                  </tr>
                </table>
            </td>
          </tr>
          <tr>
            <td><b>To revise BAST No</b></td>
            <td>:</td>
            <td>
            	<table width="325" border="0">
                  <tr>
                    <td>
                    	_____________________________________</td>
                  </tr>
                </table>
            </td>
          </tr>
          <tr>
            <td><b>Description of Revision</b></td>
            <td>:</td>
            <td>
            <table width="400" border="0">
                <tr>
                  <td width="35">
                     <table width="35" border="1">
                       <tr>
                         <td>&nbsp;</td>
                       </tr>
                     </table>
                   </td>
                 <td width="205">Changing Script</td>
                 <td width="35">
                  <table width="35" border="1">
                       <tr>
                         <td>&nbsp;</td>
                       </tr>
                  </table>
                 </td>
                  <td width="205">Adding Script</td>
               </tr>
                </table>
            </td>
          </tr>
        </table>
    </td>
  </tr>
</table>
<p><b>I. Perso Script</b></p>
<table style="width:989px; table-layout: fixed" border="1" bgcolor="#000000">
  <tr>
    <th style="width:50px" bgcolor="#FFFFFF" scope="col">NO.</th>
    <th style="width:580px" bgcolor="#FFFFFF" scope="col">Item</th>
    <th bgcolor="#FFFFFF" scope="col">File Location</th>
  </tr>
  <?php
    $i = 1;
    foreach ($data as $key) {
  ?>
  <tr>
    <td bgcolor="#FFFFFF" align="center"><?php echo $i; ?></td>
    <td style="word-wrap: break-word" bgcolor="#FFFFFF"><?php echo $key -> filename ?></td>
    <td style="word-wrap: break-word" bgcolor="#FFFFFF"><?php echo $data[0] -> path?></td>
  </tr>
  <?php
    $i++;
    }
  ?>
  <!-- <tr>
    <th colspan="3" bgcolor="#FFFFFF" align="left">Lokasi File : <?php echo $data[0] -> path?></th>
  </tr> -->
</table>
<div>
	<br/>
</div>
<div class="footer">
<table width="989" border="1" bgcolor="#000000">
  <tr>
    <td width="329" rowspan="2" align="left" valign="top" bgcolor="#FFFFFF"><b>NOTE:</b></td>
    <td width="329" align="center" bgcolor="#FFFFFF"><b>SPRS</b></td>
    <td width="329" align="center" bgcolor="#FFFFFF"><b>SITC</b></td>
  </tr>
  <tr>
    <td height="69" bgcolor="#FFFFFF">
    	<table width="329" height="69" border="0">
          <tr>
            <td width="11" align="left" valign="top"><b>2</b></td>
            <td width="308" align="center" valign="bottom">(...........................................)</td>
          </tr>
        </table>
    </td>
    <td height="69" bgcolor="#FFFFFF">
    	<table width="329" height="69" border="0">
          <tr>
            <td width="11" align="left" valign="top"><b>1</b></td>
            <td width="308" align="center" valign="bottom">(...........................................)</td>
          </tr>
        </table>
    </td>
  </tr>
  <tr>
    <td colspan="3" align="center" bgcolor="#FFFFFF">
    	<b>
          This column fill when SITC release new BAST for revised script of perso
        </b>
    </td>
    </tr>
  <tr>
    <td colspan="2" rowspan="2" bgcolor="#FFFFFF">
    	<table width="644" border="0">
          <tr>
            <td width="430" align="left">
            <b>The old script was deleted from Machine: </b>
            <b>
            <input name="" type="checkbox" value="" />
            MPR-1
            &nbsp;&nbsp;
            <input name="" type="checkbox" value="" />
            MPR-2
            &nbsp;&nbsp;
            <input name="" type="checkbox" value="" />
            MPR-3
            </b>
            </td>
          </tr>
          <tr>
            <td align="left">
                <b>
                <input name="" type="checkbox" value="" />
                MPR-5
                &nbsp;&nbsp;
                <input name="" type="checkbox" value="" />
                SCP 5600
                &nbsp;&nbsp;
                <input name="" type="checkbox" value="" />
                Manual OS Loading
                &nbsp;&nbsp;
                <input name="" type="checkbox" value="" />
                __________________________
                </b>
            </td>
          </tr>
          <tr>
            <td align="left" valign="bottom">

                <table width="375" border="0">
             	 <tr>
                 	<td align="left">
                    	<b>
                        Delete Date :
                        </b>
                    </td>
                	<td width="70">
                    <table width="63" border="1">
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                    </table>
				</td>
                <td width="10">/</td>
                <td width="70">
                	<table width="63" border="1">
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                    </table>
                </td>
                <td width="11">/</td>
                <td width="70">
                	<table width="63" border="1">
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                    </table>
                </td>
              </tr>
            </table>
            </td>
          </tr>
          <tr>
            <td align="left">
            	<b>
                	New BAST No :
                </b>
            </td>
          </tr>
        </table>
	</td>
    <td align="center" bgcolor="#FFFFFF"><b>SPRS</b></td>
  </tr>
  <tr>
    <td height="69" align="center" valign="bottom" bgcolor="#FFFFFF">(...........................................)</td>
  </tr>
</table>
<table width="989" border="0">
	<tr>
    	<td align="left">
        	<b>
	        </b>
    <br/>
    <p align="center"><b>1 of 2</b></p>
      </td>
    </tr>
</table>

</div>

<style>
      .footer {
          position: fixed;
          left: 0;
          bottom: 18%;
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
