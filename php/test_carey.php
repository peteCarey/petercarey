<!DOCTYPE html>
<html>
<body>

<?php
	// declare variables
	$csv = array();
	$b =array();
	$c =array();
	$d =array();
	$final_array =array();

	$file = fopen('input.csv', 'r');
		while (($result = fgetcsv($file)) !== false)
			{
			$csv[] = $result;
			}
	fclose($file);

	$pick_location = array_column($csv,2);
	$picklength = count($pick_location);

	//title is ok just want to reorder other items in pic location column start at second element in array , hence x = 1
	for($x = 1; $x < $picklength; $x++) {
	// get the number part of the array string beginning with 2 letters ie AF 7
		$numberFound = substr($pick_location[$x],3,1);
		// Don't want AB 10
		if ($numberFound != "0"){ 
			$newstr = "0". $numberFound;		
			// get the first 2 characters of the string ie AC
			$strStart = substr($pick_location[$x],0,3);
			//concatenate the 2 strings and put them in array element 
			$pick_location[$x] = $strStart . $newstr;
			}
		}
		
	asort($pick_location); //sort pick_location array
	$product_cc = array_column($csv,0);
	$prodlength = count($product_cc);
	$quantity = array_column($csv,1);
	$qtylength = count($quantity);

		foreach ($pick_location as $idx => $val ) {
			$all_array[] = [ $val, $product_cc[$idx], $quantity[$idx] ];
		}

	array_multisort($all_array); // multisort array all_array
	$headers = array_pop($all_array); // put array headings into their own array
	$arrLength = count($all_array);

	// Print all the keys and values one by one
	$keys = array_keys($all_array);
	for($i = 0; $i < $arrLength; $i++) {	
		foreach($all_array[$keys[$i]] as $key => $value) {  
			if ($key == 0 ){
				if (strpos($value, " ") != 1){				
					$b[] = $all_array[$i];
				}
				if (strpos($value, " ") == 1){	
					$c[] = $all_array[$i]; // creates new array $c passing value of key - array holds pick-location with 1 letter sequence ie A 1
				}
			}		
		}
	}

	asort($b); // sort array b
	sort($c);  // sort array c
	$d = array_merge($c, $b); // merge arrays c and b
	array_unshift($d,$headers); //insert Headings to top of array d		
	$dLength = count($d);
	$keys = array_keys($d);
	$currVal = "";
	$prevVal = "";

	for($i = 0; $i < $dLength; $i++) {	
		foreach($d[$keys[$i]] as $key => $value) {
			if ($key == 1 ){
				$currVal = $value;
				if ($currVal == $prevVal){
					$sumTotal = $currVal + $prevVal;
					$rowNo = $keys[$i];
					$new_values = array();
					foreach($d as $value) {
						if(isset($new_values[$value[1]])) {
							$temp = $new_values[$value[1]];
							$temp[0] =  $value[0];
							$temp[2] = $temp[2] + $value[2];
							$new_values[$value[1]] = $temp;
						}
						else {
								$new_values[$value[1]] = $value;
						}
					}
					$new_values = array_values($new_values); // reindex keys
				}
				$prevVal = $currVal ;	
			}    
		}
	}

	$fp = fopen('output_carey.csv', 'w');
	foreach ($new_values as $fields) {
		fputcsv($fp, $fields);
	}
//	fclose($fp);
?>

</body>
</html>