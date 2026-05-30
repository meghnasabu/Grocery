<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User View Shop</title>

<!-- ✅ Card Styling -->
<style>
    body{
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 30px;
    }

    h2{
        text-align: center;
        color: #333;
        margin-bottom: 25px;
    }

    /* 🔹 Filter Card */
    .filter-card{
        background: #fff;
        max-width: 900px;
        margin: 0 auto 30px auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .filter-row{
        display: flex;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .filter-group{
        flex: 1;
        min-width: 200px;
    }

    label{
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #555;
    }

    select{
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        background: #fff;
        transition: border 0.2s ease;
    }
    select:focus{
        border-color: #5e72e4;
        outline: none;
    }

    /* 🔹 Results Grid */
    #result{
        margin: 0 auto;
        display: flex;
        gap: 20px;
            justify-content: center;
    }

    /* 🔹 Individual Shop Card */
    .shop-card{
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.06);
        padding: 20px;
        text-align: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .shop-card:hover{
        transform: translateY(-4px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }

    .shop-card h3{
        color: #333;
        margin: 0 0 10px 0;
        font-size: 18px;
    }

    .shop-card p{
        color: #666;
        font-size: 14px;
        margin: 4px 0;
    }

    /* Responsive */
    @media (max-width: 600px){
        .filter-row{
            flex-direction: column;
        }
    }
/* Grid Layout */
.shop-grid{
  display: flex
;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    padding: 10px;
}

/* Individual Card */
.shop-card{
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.shop-card:hover{
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}

/* Shop Image */
.shop-logo{
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Shop Name */
.shop-name{
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
}

/* Info */
.shop-info{
    font-size: 14px;
    color: #555;
    margin: 5px 0;
}

/* Buttons */
.shop-actions{
    margin-top: 15px;
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}
.btn{
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    transition: 0.2s ease;
}
.btn.view{
    background: #5e72e4;
    color: #fff;
}
.btn.view:hover{
    background: #324cdd;
}
.btn.product{
    background: #2dce89;
    color: #fff;
}
.btn.product:hover{
    background: #24a36c;
}

/* No result text */
.no-result{
    grid-column: 1 / -1;
    text-align: center;
    color: #777;
    font-size: 16px;
    padding: 20px 0;
}

</style>
</head>

<body onload="getShop()">

<form id="form1" name="form1" method="post" action="">
    <h2>Find Shops</h2>

    <!-- ✅ Filter Card -->
    <div class="filter-card">
        <div class="filter-row">
            <div class="filter-group">
                <label for="sel_district">District</label>
                <select name="sel_district" id="sel_district" 
                        onchange="getPlace(this.value),getShop()">
                  <option value="">--- Select ---</option>
                  <?php
                  $selQry="select * from tbl_district";
                  $row=$con->query($selQry);
                  while($data=$row->fetch_assoc())
                  { 
                  ?>
                  <option value=<?php echo $data['district_id']?>><?php echo $data['district_name']?></option>
                  <?php
                  }
                  ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="sel_place">Place</label>
                <select name="sel_place" id="sel_place" onchange="getShop()" >
                    <option value="">--- Select ---</option>
                </select>
            </div>
        </div>
    </div>

    <!-- ✅ Results Grid -->
    <div id="result">
        <!-- AJAX shop results appear here as .shop-card -->
    </div>
</form>

<script src="../Assets/JQ/jQuery.js"></script> 
<script>
    function getPlace(did) {
        $.ajax({
            url:"../Assets/Ajaxpages/AjaxPlace.php?did="+did,
            success: function(html){
                $("#sel_place").html(html);
            }
        });
    }
    function getShop() {
        var did = document.getElementById('sel_district').value;
        var pid = document.getElementById('sel_place').value;
        $.ajax({
            url:"../Assets/Ajaxpages/Ajaxsearch.php?did="+did+"&pid="+pid,
            success: function(html){
                $("#result").html(html);
            }
        });
    }
</script>

</body>
</html>
<?php
include('Footer.php');
?>
