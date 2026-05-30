<?php





?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>ranklist</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>FirstName</td>
      <td><label>
        <input type="text" name="txt_fname" id="txt_fname" />
      </label></td>
    </tr>
    <tr>
      <td>SecondName</td>
      <td><label>
        <input type="text" name="txt_sname" id="txt_sname" />
      </label></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><label>
        <input type="radio" name="radio" id="btn_gender" value="btn_gender" />
      Male 
      <input type="radio" name="radio" id="btn_female" value="btn_female" />
      Female</label></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label>
        <textarea name="txt_address" id="txt_address" cols="45" rows="5"></textarea>
      </label></td>
    </tr>
    <tr>
      <td>Qualification</td>
      <td><label>
        <input type="checkbox" name="btn_bca" id="btn_bca" />
      BCA 
      <input type="checkbox" name="btn_mca" id="btn_mca" />
      MCA</label></td>
    </tr>
    <tr>
      <td>Department</td>
      <td><label>
      <select name="btn_select" id="btn_select">
        </select>
      </label></td>
    </tr>
    <tr>
      <td>Mark1</td>
      <td><label>
        <input type="text" name="txt_mark1" id="txt_mark1" />
      </label></td>
    </tr>
    <tr>
      <td>Mark2</td>
      <td><label>
        <input type="text" name="txt_mark2" id="txt_mark2" />
      </label></td>
    </tr>
    <tr>
      <td>Mark3</td>
      <td><label>
        <input type="text" name="txt_mark3" id="txt_mark3" />
      </label></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input name="btn_save" type="submit" id="btn_save" value="Save" />
        <input name="btn_cancel" type="submit" id="btn_cancel" value="Cancel" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>