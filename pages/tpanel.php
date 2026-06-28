<style>
    table{
        width: 80%;
        margin: 0 auto;
        border: 2px solid gray ;
        border: collapse;

    }
    table td{
        border: 1px solid gray;
        padding: 20px;
    }
    table caption{
        text-align: left;
        font-size: 1.3em;;
    }
    p{
        width: 90%;
        text-align: right;
    }
</style>

<div class="main">
    <div class="container">
		<div class="row content-top">
            <div class="col-md-12">
		        <h3 class="m_2">Welcome , <?php  echo  $data["cname"]; ?></h3>

                <p><a href=".?action=logout">Logout</a></p>
                <table>
                    <caption>Personal Information</caption>
                    <tr>
                        <td>Trainee ID</td>
                        <td>AGW-<?php  echo $data ["cid"];?></td>
                    </tr>
                    <tr>
                        <td>Trainee Name</td>
                        <td><?php  echo $data ["cname"];?></td>
                    </tr>
                    <tr>
                        <td>Trainee Contact</td>
                        <td><?php  echo $data ["ccontact"];?></td>
                    </tr>
                    <tr>
                        <td>Trainee Address</td>
                        <td><?php  echo $data ["cadd"];?></td>
                    </tr>
                    <tr>
                        <td>Trainee Email</td>
                        <td><?php  echo $data ["cemail"];?></td>
                    </tr>
                    
                </table>
            </div>
        </div>
    </div>
</div>
