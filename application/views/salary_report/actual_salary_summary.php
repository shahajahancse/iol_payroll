<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Monthly Salary Summary Report</title>
<link rel="stylesheet" type="text/css" href="../../../../../../css/print.css" media="print" />

<style type="text/css">
.sal tr td{
border:1px #000000 solid;
border-top-style:none;
border-left-style:none;
padding-right:2px;

}
.sal{
border:1px #000000 solid;
   border-bottom-style: none;
   border-right-style: none;
   }
   
.det tr td{
border:1px #000000 solid;
border-top-style:none;
border-left-style:none;

}
.det{
border:1px #000000 solid;
   border-bottom-style: none;
   border-right-style: none;
   }
.bottom_txt_design
{
	 border-top:1px solid;
	 width:170px;
	 font-weight:bold;
}
.bottom_txt_manager_design
{
	border-top:1px solid;
	 width:170px;
}
</style>
<style type="text/css">
body{ font-family:'Segoe UI',Tahoma,Arial,sans-serif; color:#1f2937; }
table.sal{ border-collapse:separate !important; border-spacing:0; border:1px solid #1e3a5f !important; border-radius:6px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,.12); }
.sal tr td{ border:0 !important; border-bottom:1px solid #d9e0ea !important; border-right:1px solid #e3e8f0 !important; padding:5px 8px !important; font-family:'Segoe UI',Tahoma,Arial,sans-serif; }
.sal tr td:last-child{ border-right:0 !important; }
/* header */
.sal tr:first-child td{ background:linear-gradient(#274c77,#1e3a5f) !important; color:#fff; font-size:12px; text-align:center; vertical-align:middle; border-right:1px solid #3b5f8f !important; border-bottom:0 !important; letter-spacing:.3px; }
/* department rows */
.sal tr.dept-row td{ background:#dbe7f5 !important; color:#14365d; font-weight:700; font-size:13px !important; text-align:left; border-top:1px solid #9db7d6 !important; border-bottom:1px solid #9db7d6 !important; padding:6px 10px !important; }
.sal tr.dept-row .mp-badge{ float:right; background:#1e3a5f; color:#fff; border-radius:10px; padding:1px 10px; font-size:11px; font-weight:600; }
/* section rows */
.sal tr.sec-row td{ background:#fff; font-size:12px; }
.sal tr.sec-row td:first-child{ padding-left:22px !important; font-size:12px !important; color:#374151; }
.sal tr.sec-row:nth-child(even) td{ background:#f7f9fc; }
.sal tr.sec-row:hover td{ background:#eaf2fd !important; }
/* grand total */
.sal tr.grand-row td{ background:linear-gradient(#274c77,#1e3a5f) !important; color:#fff; font-size:13px !important; font-weight:700; border-right:1px solid #3b5f8f !important; border-bottom:0 !important; }
@media print{ .sal{ box-shadow:none; } .sal tr:first-child td,.sal tr.grand-row td,.sal tr.dept-row td{ -webkit-print-color-adjust:exact; print-color-adjust:exact; } }
</style>
</head>

<body>

<div style="width:auto; ">
<?php 
//$unit_name['unit_name'] = $this->db->where("unit_id",$grid_unit)->get('pr_units')->row()->unit_name;

//$data['unit_id'] = $grid_unit;
$this->load->view("head_english");
?>


<div style=" margin:0 auto;  overflow:hidden; font-family: 'Times New Roman', Times, serif; width:100%; ">
	<div  style="font-size:13px; font-weight:bold; text-align:center; width:100%;">
	<?php 
	if($grid_status == 1)
	{ echo 'Reguler Employee '; }
	elseif($grid_status == 2)
	{ echo 'New Employee '; }
	elseif($grid_status == 3)
	{ echo 'Left Employee '; }
	elseif($grid_status == 4)
	{ echo 'Resign Employee '; }
	elseif($grid_status == 6)
	{ echo 'Promoted Employee '; }
	?>
	Monthly Salary Summary of 
	<?php 
	$date = $salary_month;
	$year=trim(substr($date,0,4));
	$month=trim(substr($date,5,2));
	$date_format = date("F-Y", mktime(0, 0, 0, $month, 1, $year));
	echo $date_format;
	
	?></div>
	<br />
	
	<table class="sal" border="1" cellspacing="0" cellpadding="0" style="font-size:12px; margin:0 auto;">

		<tr height="20" align="center" style="font-weight:bold; background-color:#CCC;">
			<td height="60"  width="200">Department</td>
			<td   width="150">Total MP</td>
			<td   width="150">Cash MP</td>
			<td   width="150">Bank MP</td>
			<td   width="150">Gross  Salary</td>
			<td   width="150">Basic  Salary</td>
			<td   width="150">House Rent</td>
			<td   width="150">Medical Allowance</td>
			<td   width="150">Food Allowance</td>
			<td   width="150">Conveyance Allowance </td>
			<td   width="150">Salary Amount</td>
			<td   width="150">OT Hour</td>
			<td   width="150">OT Amount</td>
			<td   width="150">Attn Bonus</td>
			<td   width="150">Cash TTl Amount</td>
			<td   width="150">Bank TTl Amount</td>
			<td   width="150">Cash & Bank TTL Amount</td>
		</tr>
  	
		<?php
			$gt_mp 			= 0;
			$gt_cash_mp 	= 0;
			$gt_bank_mp 	= 0;
			$gt_gross 		= 0;
			$gt_basic 		= 0;
			$gt_house_r		= 0;
			$gt_medical 	= 0;
			$gt_food 		= 0;
			$gt_transport 	= 0;
			$gt_salary_amt 	= 0;
			$gt_ot_hour 	= 0;
			$gt_ot_amount 	= 0;
			$gt_attn_bonus 	= 0;
			$gt_cash_salary = 0;
			$gt_bank_salary = 0;
			$gt_net_salary	= 0;
			$total_gross_salary = 0;
			// dd($values);
			// foreach ($values as $item) {
			//     $sec_name_en = $item->sec_name_en;
			//     if (isset($counts[$sec_name_en])) {
			//         $counts[$sec_name_en]++;
			//     } else {
			//         $counts[$sec_name_en] = 1;
			//     }
			// }
			// $count = count($counts);
		// department-wise MP count for header rows
		$dept_mp = array();
		foreach($values as $r0){
			$k0 = isset($r0->dept_id) ? $r0->dept_id : 0;
			$dept_mp[$k0] = (isset($dept_mp[$k0]) ? $dept_mp[$k0] : 0) + $r0->emp_cash + $r0->emp_bank;
		}
		$prev_dept = null;
		foreach($values as $row)
		{
			$cur_dept = isset($row->dept_id) ? $row->dept_id : 0;
			if ($cur_dept !== $prev_dept) {
				$dname = !empty($row->dept_name) ? $row->dept_name : 'Not Assigned';
				echo "<tr class='dept-row'><td colspan='16'>".$dname."<span class='mp-badge'>Total MP: ".$dept_mp[$cur_dept]."</span></td></tr>";
				$prev_dept = $cur_dept;
			}
			echo "<tr class='sec-row'>";
			
			echo "<td style='text-align:left;'>";
			echo isset($row->sec_name_en) ? $row->sec_name_en : (isset($row->line_name_en) ? $row->line_name_en : 'Not Assigned');
			echo "</td>";
			
			$total_emp = $row->emp_cash + $row->emp_bank;
			echo "<td align='center'>";
			echo $total_emp;
			echo "</td>";
			$gt_mp = $gt_mp + $total_emp;
			 
			echo "<td align='center'>";
			echo $row->emp_cash;
			echo "</td>";
			$gt_cash_mp = $gt_cash_mp + $row->emp_cash;
			
			echo "<td align='center'>";
			echo $row->emp_bank;
			echo "</td>";
			$gt_bank_mp = $gt_bank_mp + $row->emp_bank;
			$total_gross_salary = $row->cash_sum + $row->bank_sum;
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_gross_salary);
			echo "</td>";
			$gt_gross = $gt_gross + $total_gross_salary;
			
			//BASIC SALARY		
			$total_basic_salary = $row->cash_sum_basic_sal + $row->bank_sum_basic_sal;
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_basic_salary);
			echo "</td>";
			$gt_basic = $gt_basic + $total_basic_salary;
			
			//HOUSE RENT		
			$total_house_rent = $row->cash_sum_house_r + $row->bank_sum_house_r;
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_house_rent);
			echo "</td>";
			$gt_house_r = $gt_house_r + $total_house_rent;
			
			//MEDICAL ALLOWANCE	
			$total_medical_a = $row->cash_sum_medical_a + $row->bank_sum_medical_a;
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_medical_a);
			echo "</td>";
			$gt_medical = $gt_medical + $total_medical_a;
			
			//FOOD ALLOWANCE	
			$total_food_allow = $row->cash_sum_food_allow + $row->bank_sum_food_allow;
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_food_allow);
			echo "</td>";
			$gt_food = $gt_food + $total_food_allow;
			
			//TRANSPORT ALLOWANCE	
			$total_trans_allow = $row->cash_sum_trans_allow + $row->bank_sum_trans_allow;
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_trans_allow);
			echo "</td>";
			$gt_transport = $gt_transport + $total_trans_allow;
	
			// Same formulas as actual_salary_sheet.php
			$total_ot_amount = (float)$row->sh_ot_amt_cash + (float)$row->sh_ot_amt_bank;
			$total_attn_bonus = (float)$row->cash_att_bonus + (float)$row->bank_att_bonus;
			$total_salary_amount = (float)$row->sh_salary_amt_cash + (float)$row->sh_salary_amt_bank;
			
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_salary_amount);
			echo "</td>";
			$gt_salary_amt = $gt_salary_amt + $total_salary_amount;
			
			//TOTAL OT HOUR (Full OT = regular OT + extra OT)
			$total_ot_hour = (float)$row->cash_sum_ot_hour + (float)$row->eot_cash_sum + (float)$row->bank_sum_ot_hour + (float)$row->eot_bank_sum;
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_ot_hour); // Full OT
			echo "</td>";
			$gt_ot_hour = $gt_ot_hour + $total_ot_hour;
			
			//TOTAL OT AMOUNT 
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_ot_amount);
			echo "</td>";
			$gt_ot_amount = $gt_ot_amount + $total_ot_amount;
						
			//TOTAL ATTENDANCE BONUS
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_attn_bonus);
			echo "</td>";
			$gt_attn_bonus = $gt_attn_bonus + $total_attn_bonus;
			
			//CASH TOTAL NET WAGES
			$cash_net_wages = (float)$row->sh_net_pay_cash;
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($cash_net_wages);
			echo "</td>";
			$gt_cash_salary = $gt_cash_salary + $cash_net_wages;
			
			//BANK TOTAL NET WAGES
			$bank_net_wages = (float)$row->sh_net_pay_bank;
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($bank_net_wages);
			echo "</td>";
			$gt_bank_salary = $gt_bank_salary + $bank_net_wages;
			
			//CASH & BANK TOTAL NET WAGES
			$total_net_pay_with_stamp = $cash_net_wages + $bank_net_wages;							 	

			
			echo "<td align='right' style='padding-right:5px;'>";
			echo number_format($total_net_pay_with_stamp);
			echo "</td>";
			$gt_net_salary = $gt_net_salary + $total_net_pay_with_stamp;

			echo "</tr>";
		}
		echo "<tr class='grand-row'>";
		
		echo "<td align='center'>";
		echo "Total";
		echo "</td>";
		
		echo "<td align='center'>";
		echo $gt_mp;
		echo "</td>";
		
		echo "<td align='center'>";
		echo $gt_cash_mp;
		echo "</td>";
		
		echo "<td align='center'>";
		echo $gt_bank_mp;
		echo "</td>";
		
		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_gross);
		echo "</td>";
		
		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_basic);
		echo "</td>";
		
		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_house_r);
		echo "</td>";
		
		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_medical);
		echo "</td>";
		
		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_food);
		echo "</td>";

		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_transport) ;
		echo "</td>";

		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_salary_amt);
		echo "</td>";

		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_ot_hour);
		echo "</td>";

		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_ot_amount);
		echo "</td>";

		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_attn_bonus);
		echo "</td>";
		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_cash_salary);
		echo "</td>";
		
		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_bank_salary);
		echo "</td>";
		echo "<td align='right' style='padding-right:5px;'>";
		echo number_format($gt_net_salary);
		echo "</td>";
				
		echo "</tr>";
	?>
		<tr>
			<td colspan="17">
				<?php $this->load->view("authorised_signature");?>
			</td>
		</tr>
	</table>

	
</body>
</html>