
<?php
$cart=mysqli_connect("localhost","root","","gebd");

if(!$cart){
    echo "eche connection :" . mysqli_connect_errno();
}
$email=$_POST['email'];
$pass=$_POST['pass'];
$req1="INSERT INTO `account`(`email`, `password`) VALUES ('$email','$pass')";
$q1=mysqli_query($cart,$req1);
$sql="select * from account";
$res=mysqli_query($cart,$sql);

if(mysqli_num_rows($res)>0){
    echo" <table border='1' cellpadding='5'>";
    echo" <tr>
    <th>email </th>
    <th> password </th>
    
    </tr>"; 
    while($row=mysqli_fetch_assoc($res)){
        
  
        
            echo"
            <tr>
            <td>{$row['email']}</td>
            <td>{$row['password']}</td>
            
            
            
            
            
            </tr>";
        
  
    }

}
else{
    echo'aucun utilisateur trouve';
}
mysqli_close($cart);
?>  

