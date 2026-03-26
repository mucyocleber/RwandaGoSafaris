<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{ 
	// code for cancel
if(isset($_REQUEST['eid']))
	{
$eid=intval($_GET['eid']);
$status=1;

$sql = "UPDATE tblenquiry SET Status=:status WHERE  id=:eid";
$query = $dbh->prepare($sql);
$query -> bindParam(':status',$status, PDO::PARAM_STR);
$query-> bindParam(':eid',$eid, PDO::PARAM_STR);
$query -> execute();

$msg="Enquiry  successfully read";
}


// Code for deletion
if($_GET['action']=='delete')
{
$id=intval($_GET['id']);
//$query=mysqli_query($con,"delete from tbltourpackages where PackageId =:id");
$sql ="delete from tblenquiry where id =:id";
$query = $dbh -> prepare($sql);
$query -> bindParam(':id', $id, PDO::PARAM_STR);
$query->execute();
 echo "<script>alert('Eqnuiry deleted.');</script>";
 echo "<script>window.location.href='manage-enquires.php'</script>";

}



	?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Manage Enquiries</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
<script src="js/jquery-2.1.4.min.js"></script>
<style>
body { font-family: 'Inter', system-ui, sans-serif; background: #f8fafc; }
.main-content { margin-left: 300px; margin-top: 75px; min-height: calc(100vh - 75px); padding: 24px; transition: all 0.4s ease; }
@media (max-width: 768px) { .main-content { margin-left: 0; margin-top: 60px; padding: 16px; } }
</style>
</head> 
<body>
<?php include('includes/header.php');?>
<?php include('includes/sidebarmenu.php');?>
<div class="main-content">
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Manage Enquiries</h1>
    <p class="text-gray-600">Handle customer enquiries and support tickets</p>
  </div>
  
  <?php if($error){?>
  <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
    <div class="flex"><div class="ml-3"><p class="text-sm text-red-700"><strong>ERROR:</strong> <?php echo htmlentities($error); ?></p></div></div>
  </div>
  <?php } else if($msg){?>
  <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
    <div class="flex"><div class="ml-3"><p class="text-sm text-green-700"><strong>SUCCESS:</strong> <?php echo htmlentities($msg); ?></p></div></div>
  </div>
  <?php }?>
  
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ticket ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
<?php $sql = "SELECT * from tblenquiry";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0)
{
foreach($results as $result)
{				?>		
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="text-sm font-medium text-gray-900">#TCKT-<?php echo htmlentities($result->id);?></span>
            </td>
            <td class="px-6 py-4">
              <div class="text-sm font-medium text-gray-900"><?php echo htmlentities($result->FullName);?></div>
              <div class="text-sm text-gray-500"><?php echo htmlentities($result->MobileNumber);?></div>
              <div class="text-sm text-gray-500"><?php echo htmlentities($result->EmailId);?></div>
            </td>
            <td class="px-6 py-4">
              <div class="text-sm text-gray-900"><?php echo htmlentities($result->Subject);?></div>
            </td>
            <td class="px-6 py-4">
              <div class="text-sm text-gray-900 max-w-xs truncate"><?php echo htmlentities(substr($result->Description, 0, 100)) . (strlen($result->Description) > 100 ? '...' : ''); ?></div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
              <?php echo date('M j, Y', strtotime($result->PostingDate));?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <?php if($result->Status==1) { ?>
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                  <i class="fas fa-check-circle mr-1"></i>Read
                </span>
              <?php } else { ?>
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                  <i class="fas fa-clock mr-1"></i>Pending
                </span>
              <?php } ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <div class="flex space-x-2">
                <?php if($result->Status!=1) { ?>
                  <a href="manage-enquires.php?eid=<?php echo htmlentities($result->id);?>" 
                     onclick="return confirm('Mark as read?')" 
                     class="text-green-600 hover:text-green-900" title="Mark as Read">
                    <i class="fas fa-check"></i>
                  </a>
                <?php } ?>
                <a href="manage-enquires.php?action=delete&id=<?php echo $result->id;?>" 
                   onclick="return confirm('Do you really want to delete?')" 
                   class="text-red-600 hover:text-red-900" title="Delete">
                  <i class="fas fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
						 <?php } }?>
        </tbody>
      </table>
    </div>
  </div>
  
  <div class="mt-6 bg-white border-t border-gray-200 px-6 py-3 text-center">
    <p class="text-sm text-gray-500">&copy; 2024 RwandaGo & Safaris. All Rights Reserved</p>
  </div>
</div>
</body>
</html>
<?php } ?>