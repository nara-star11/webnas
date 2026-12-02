<table border="1">
<tr>
    <th> no </th> <th> kode </th>  <th> kompetensi </th> <th> nis </th> <th> nama </th> <th> tahun_angkatan </th> <th> file_foto </th> <th> delete </th>
</tr> 

<?php 
$conn = mysqli_connect ("localhost", "root", "", "ujian_24nasywa");

$databaca= "select *from nasywa_xsija2" ;

$datares=mysqli_query($conn,$databaca) ; 

while ($datarr=mysqli_fetch_array($datares) ) {

echo " <tr> ";
echo "<td> ". $datarr[0] . "</td>" ;
echo "<td> " . $datarr[1] . "</td>" ;
echo "<td> " . $datarr[2] . "</td>" ;
echo "<td> " . $datarr[3] . "</td>" ;
echo "<td> " . $datarr[4] . "</td>" ;
echo "<td> " . $datarr[5] . "</td>" ;
echo "<td> <img src='up/" . $datarr[6] . "' width='100' height='100'> </td>";
echo "<td> <a href=delete.php?pilno=" . $datarr[0]. " > Delete </a> </td>" ;
echo " </tr> "  ; }