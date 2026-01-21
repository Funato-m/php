<?php
function triangle($bottom,$height)
{
    $result = ($bottom * $height) / 2;
    return $result;
}
$total = triangle(6,6);
echo $total;
?>

<?php
function square($a,$b)
{
    $result2 = $a * $b;
    return $result2;
}
$total2 = square(3,5);
echo $total2;
?>

<?php
function trapezoid($c,$d,$e)
{
    $result3 = ($c + $d) * $e / 2;
    $return $result3;
}
$total3 = trapezoid(5,6,4);
echo $total3;
?>
