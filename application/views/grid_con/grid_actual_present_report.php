<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title> Daily
        <?php
			if ($daily_status == 2)
			{
				echo "Absent";
			}
			else if($daily_status == 1)
			{
				echo "Present";
			}
			else if($daily_status == 3)
			{
				echo "Leave";
			}
			elseif($daily_status == 4)
			{
				echo "Late";
			}
			elseif($daily_status == 5)
			{
				echo "OT";
			}
			elseif($daily_status == 6)
			{
				echo "EOT";
			}
			elseif($daily_status == 7)
			{
				echo "OUT & IN";
			}
			elseif($daily_status == 8)
			{
				echo "Punch Miss";
			}
		?>
        Report
	</title>
    <style>
		body { font-family: 'Segoe UI', Roboto, Arial, sans-serif; color:#1f2937; background:#fff; }
		.rpt-title { font-size:15px; font-weight:600; color:#1e3a5f; letter-spacing:.3px; margin:6px 0 12px; }
		#btnExport { background:#1e3a5f; color:#fff; border:none; border-radius:6px; padding:6px 14px; font-size:12px; }
		#btnExport:hover { background:#2c5282; }
		.rpt { border-collapse:collapse; font-size:12px; width:1200px; margin-bottom:20px; border:1px solid #94a3b8; }
		.rpt th { background:#1e3a5f; color:#fff; font-weight:600; padding:8px 6px; text-align:center; border:1px solid #94a3b8; }
		.rpt td { padding:5px 6px; border:1px solid #cbd5e1; }
		.rpt tr.emp:nth-child(even) td { background:#f9fafb; }
		.rpt tr.emp:hover td { background:#eef4fb; }
		.rpt td.dept { background:#dbe7f5; color:#1e3a5f; font-size:14px; font-weight:700; padding:8px 10px; border:1px solid #94a3b8; }
		.rpt td.sec { background:#f1f5f9; color:#334155; font-size:13px; font-weight:600; padding:5px 10px 5px 30px; border:1px solid #cbd5e1; }
		.cnt { font-weight:500; font-size:11px; color:#64748b; margin-left:6px; }
		.c { text-align:center; } .l { text-align:left; }
		.badge { display:inline-block; padding:1px 8px; border-radius:10px; font-size:11px; font-weight:600; background:#e0ecf9; color:#1e3a5f; }
		@media print {
			.rpt { width:100% !important; }
			#btnExport { display: none; }
			.rpt th, .rpt td.dept, .rpt td.sec { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
		}
    </style>
</head>

<body style="margin: 0px;" id="report-data">
    <?php $this->load->view("head_english"); ?>
	<button style='margin-left:50px; cursor:pointer;' id="btnExport">Download as Excel</button>

    <div align="center" style=" margin:0 auto;  overflow:hidden;">
        <div class="rpt-title"> Daily
            <?php echo "Present"; ?> Report , Date
            <?php echo date("d/m/Y",strtotime($date)); ?>
        </div>

	<table class="rpt">
            <?php $this->load->model('Grid_model'); $i=1; ?>
			<tr>
				<th>SL</th>
				<th>ID</th>
				<th>Employee Name</th>
				<th>Designation</th>
				<th>Section</th>
				<th>Emp Type</th>
				<th>Per Shift</th>
				<th>Shift</th>
				<th>In Time</th>
				<th>Out Time</th>
				<th>OT Hour</th>
				<th>EOT Hour</th>
				<!-- <th>Modify EOT</th>
				<th>Deduct EOT</th> -->
				<th>Total OT</th>
			</tr>

			<?php
			$groupedData = array();
			if (!empty($values)) {
				foreach ($values as $row) {
					$dept_name = !empty($row['dept_name']) ? trim($row['dept_name']) : 'No Department';
					$sec_name  = !empty($row['sec_name_en']) ? trim($row['sec_name_en']) : 'No Section';
					$groupedData[$dept_name][$sec_name][] = $row;
				}
			}
			uksort($groupedData, 'strcasecmp');
			foreach ($groupedData as &$sections) {
				uksort($sections, 'strcasecmp');
			}
			unset($sections);
			$sl = 1;
			foreach ($groupedData as $dept_name => $sections) { ?>
			<?php
				$dept_total = 0;
				foreach ($sections as $s_emps) { $dept_total += count($s_emps); }
			?>
				<tr>
					<td colspan='13' class='dept'>Department : <?php echo htmlspecialchars($dept_name); ?><span class='cnt'>Total <?php echo $dept_total; ?></span></td>
				</tr>
			<?php foreach ($sections as $sec_name => $employees) { ?>
				<tr>
					<td colspan='13' class='sec'>Section : <?php echo htmlspecialchars($sec_name); ?><span class='cnt'><?php echo count($employees); ?> employees</span></td>
				</tr>
				<?php foreach ($employees as $row) { ?>
				<tr class="emp">
					<td class="c"><?php echo $sl++; ?></td>
					<td class="c"><?php echo $row['emp_id']?></td>
					<td class="l"><?php echo $row['name_en']?></td>
					<td class="l"><?php echo $row['desig_name']?></td>
					<td class="l"><?php echo $row['sec_name_en']?></td>
					<td class="c"><span class="badge"><?php echo htmlspecialchars($row['worker_type']); ?></span></td>
					<td class="l"><?php echo !empty($row['emp_per_shift']) ? $row['emp_per_shift'] : ''; ?></td>
					<td class="l"><?php echo $row['shift_name']?></td>
					<td class="c"><?php echo $row['in_time']; ?> </td>
					<td class="c"><?php echo $row['out_time'];?> </td>

					<td class="c"><?php echo $row['ot']?></td>
					<td class="c"><?php echo $row['eot']?></td>
					<!-- <td style="text-align:center; padding:2px">< ?php echo $row['modify_eot']?></td> -->
					<!--  <td style="text-align:center; padding:2px">< ?php echo $row['deduction_hour']?></td> -->
					<!-- <?php $total_ot = $row['ot'] + $row['eot'] + ($row['modify_eot']) - $row['deduction_hour']; ?> -->
					<?php $total_ot = $row['ot'] + $row['eot']; ?>
					<td class="c" style="font-weight:600;"><?php echo $total_ot; ?></td>
				</tr>
				<?php } ?>
			<?php } ?>
			<?php } ?>
		</table>
	</div>
	<br><br>

	<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.4/xlsx.full.min.js"></script>
	<script>
		function convert_excel(type, fn, dl) {
			var elt = document.getElementById('report-data');
			var wb = XLSX.utils.table_to_book(elt, {sheet:"Sheet JS"});
			return dl ?
				XLSX.write(wb, {bookType:type, bookSST:true, type: 'base64'}) :
				XLSX.writeFile(wb, fn || ('Reports.' + (type || 'xlsx')));
		}
		$("#btnExport").click(function(event) {
		convert_excel('xlsx');
		});
	</script>
</body>
</html>
<?php exit(); ?>
