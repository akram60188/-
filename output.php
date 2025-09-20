<?php

if (isset($_POST['convert']))
{
	$uploads_dir = 'uploads/';

	$tmp_name = $_FILES["profile_photo"]["tmp_name"];
	$ext = explode('.', $_FILES["profile_photo"]["name"]);
	$ext = $ext[1];
	$card_name = rand(0000, 9999) . '.' . $ext;
	move_uploaded_file($tmp_name, $uploads_dir . $card_name);

	$tmp_name = $_FILES["csv"]["tmp_name"];
	$ext = explode('.', $_FILES["csv"]["name"]);
	$ext = $ext[1];
	$csv_name = rand(0000, 9999) . '.' . $ext;
	move_uploaded_file($tmp_name, $uploads_dir . $csv_name);

	require('fpdf.php');

	$arr = array();
	$file = fopen($uploads_dir . $csv_name, 'r');
	while (($row = fgetcsv($file)) !== FALSE) {
		if( empty( $row[0] ) ) continue;
		$explode = explode(';', $row[0]);
		if( empty( $explode[1] ) ) continue;
		$username = str_replace('"', '', $explode[1]);
		$password = str_replace('"', '', $explode[2]);
		$arr[] = array('username' => $username, 'password' => $password);
		// $arr[] = ['username' => rand(000000000, 999999999), 'password' => rand(0000, 9999)];
	}
	fclose($file);

	$pdf = new FPDF();

	$pdf->AddPage();

	$max_cards = 100000;
	$page = intval($_POST['dim']);
	$size = intval($_POST['size']);

	if( $page == 10 )
	{
		$width = 520/1.2;
		$height = 270/1.2;
		$margin_top = 12;
		$margin_left = 12;
		$line = 0;

		$x1 = intval( intval($_POST['ux'])/1.2 );
		$y1 = intval( intval($_POST['uy'])/1.2 );
		$x2 = intval( intval($_POST['px'])/1.2 );
		$y2 = intval( intval($_POST['py'])/1.2 );

		for( $i = 1; $i < $max_cards; $i++ )
		{
			if( !isset( $arr[$i] ) ) break;
			$pdf->Image($uploads_dir . $card_name, $margin_left, ($line * $height / 5) + $margin_top, $width / 5, $height / 5);
			$pdf->Image($uploads_dir . $card_name, ($width / 5) + $margin_left + $margin_left, ($line * $height / 5) + $margin_top, $width / 5, $height / 5);

			$pdf->SetFont('Arial','B', $size);

			$pdf->SetXY( ($x1/5) + $margin_left, ($y1/5) + 2.5 + ($line * $height / 5) + $margin_top );
			$pdf->Write(0, $arr[$i]['username']);

			$pdf->SetXY( ($x2/5) + $margin_left, ($y2/5) + 2.5 + ($line * $height / 5) +$margin_top );
			$pdf->Write(0, $arr[$i]['password']);

			$i++;

			$pdf->SetXY( ($x1/5) + ($width / 5) + $margin_left * 2, ($y1/5) + 2.5 + ($line * $height / 5) + $margin_top );
			$pdf->Write(0, $arr[$i]['username']);

			$pdf->SetXY( ($x2/5) + ($width / 5) + $margin_left * 2, ($y2/5) + 2.5 + ($line * $height / 5) + $margin_top );
			$pdf->Write(0, $arr[$i]['password']);

			$margin_top += 12;
			$line++;

			if( !isset( $arr[$i+1] ) ) break;
			if( $i % 5 == 0 )
			{
				$pdf->AddPage();
				$line = 0;
				$margin_top = 12;
			}
		}
	}
	elseif($page == 21)
	{
		$divid = 8.5;

		$width = 520 / $divid;
		$height = 270 / $divid;
		$margin_top = 6;
		$margin_left = 6;
		$line = 0;

		$x1 = intval($_POST['ux']) / $divid;
		$y1 = intval($_POST['uy']) / $divid;
		$x2 = intval($_POST['px']) / $divid;
		$y2 = intval($_POST['py']) / $divid;

		for( $i = 1; $i < $max_cards; $i++ )
		{
			if( !isset( $arr[$i] ) ) break;
			$pdf->Image($uploads_dir . $card_name, $margin_left, ($line * $height) + $margin_top, $width, $height);

			$pdf->SetFont('Arial','B', $size);

			$pdf->SetXY( $x1 + $margin_left, ($y1) + 2.5 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['username']);

			$pdf->SetXY( ($x2) + $margin_left, ($y2) + 2.5 + ($line * $height) +$margin_top );
			$pdf->Write(0, $arr[$i]['password']);

			$i++;
			if( !isset( $arr[$i] ) ) break;
			$pdf->Image($uploads_dir . $card_name, ($width) + $margin_left + $margin_left, ($line * $height) + $margin_top, $width, $height);

			$pdf->SetXY( ($x1) + ($width) + $margin_left * 2, ($y1) + 2.5 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['username']);

			$pdf->SetXY( ($x2) + ($width) + $margin_left * 2, ($y2) + 2.5 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['password']);

			$i++;
			if( !isset( $arr[$i] ) ) break;
			$pdf->Image($uploads_dir . $card_name, ($width * 2) + ($margin_left * 3), ($line * $height) + $margin_top, $width, $height);

			$pdf->SetXY( ($x1) + ($width * 2) + $margin_left * 3, ($y1) + 2.5 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['username']);

			$pdf->SetXY( ($x2) + ($width * 2) + $margin_left * 3, ($y2) + 2.5 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['password']);

			$margin_top += 6;
			$line++;

			if( !isset( $arr[$i+1] ) ) break;
			if( $line == 7 )
			{
				$pdf->AddPage();
				$line = 0;
				$margin_top = 6;
			}
		}
	}
	elseif($page == 40)
	{
		$divid = 12.3;

		$width = 520 / $divid;
		$height = 270 / $divid;
		$margin_top = 6;
		$margin_left = 6;
		$line = 0;

		$x1 = intval($_POST['ux']) / $divid;
		$y1 = intval($_POST['uy']) / $divid;
		$x2 = intval($_POST['px']) / $divid;
		$y2 = intval($_POST['py']) / $divid;

		for( $i = 1; $i < $max_cards; $i++ )
		{
			if( !isset( $arr[$i] ) ) break;
			$pdf->Image($uploads_dir . $card_name, $margin_left, ($line * $height) + $margin_top, $width, $height);

			$pdf->SetFont('Arial','B', $size);

			$pdf->SetXY( $x1 + $margin_left, ($y1) + 1.4 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['username']);

			$pdf->SetXY( ($x2) + $margin_left, ($y2) + 1.4 + ($line * $height) +$margin_top );
			$pdf->Write(0, $arr[$i]['password']);

			$i++;
			if( !isset( $arr[$i] ) ) break;
			$pdf->Image($uploads_dir . $card_name, ($width) + $margin_left + $margin_left, ($line * $height) + $margin_top, $width, $height);

			$pdf->SetXY( ($x1) + ($width) + $margin_left * 2, ($y1) + 1.4 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['username']);

			$pdf->SetXY( ($x2) + ($width) + $margin_left * 2, ($y2) + 1.4 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['password']);

			$i++;
			if( !isset( $arr[$i] ) ) break;
			$pdf->Image($uploads_dir . $card_name, ($width * 2) + ($margin_left * 3), ($line * $height) + $margin_top, $width, $height);

			$pdf->SetXY( ($x1) + ($width * 2) + $margin_left * 3, ($y1) + 1.4 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['username']);

			$pdf->SetXY( ($x2) + ($width * 2) + $margin_left * 3, ($y2) + 1.4 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['password']);

			$i++;
			if( !isset( $arr[$i] ) ) break;
			$pdf->Image($uploads_dir . $card_name, ($width * 3) + ($margin_left * 4), ($line * $height) + $margin_top, $width, $height);

			$pdf->SetXY( ($x1) + ($width * 3) + $margin_left * 4, ($y1) + 1.4 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['username']);

			$pdf->SetXY( ($x2) + ($width * 3) + $margin_left * 4, ($y2) + 1.4 + ($line * $height) + $margin_top );
			$pdf->Write(0, $arr[$i]['password']);

			$margin_top += 6;
			$line++;

			if( !isset( $arr[$i+1] ) ) break;
			if( $line == 10 )
			{
				$pdf->AddPage();
				$line = 0;
				$margin_top = 6;
			}
		}
	}

	// $pdf->Output('I');

	$file = 'files/' . time() . '.pdf';
	$pdf->Output('F', $file);
	header('Location: ' . $file);
}

?>