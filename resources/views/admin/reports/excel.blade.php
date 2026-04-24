@php
    $xmlHeader = '<?xml version="1.0" encoding="UTF-8"?>';
    $processingInstruction = '<?mso-application progid="Excel.Sheet"?>';
    $grandTotal = 0;
    $no = 1;
@endphp
{!! $xmlHeader !!}
{!! $processingInstruction !!}
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
 <Styles>
  <Style ss:ID="Default" ss:Name="Normal">
   <Alignment ss:Vertical="Center"/>
   <Font ss:FontName="Calibri" ss:Size="11"/>
  </Style>
  <Style ss:ID="Title">
   <Font ss:FontName="Calibri" ss:Size="16" ss:Bold="1" ss:Color="#1E6FDB"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="Subtitle">
   <Font ss:FontName="Calibri" ss:Size="11" ss:Color="#666666"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="Header">
   <Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/>
   <Interior ss:Color="#1E6FDB" ss:Pattern="Solid"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
   </Borders>
  </Style>
  <Style ss:ID="Cell">
   <Font ss:FontName="Calibri" ss:Size="11"/>
   <Alignment ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
   </Borders>
  </Style>
  <Style ss:ID="CellCenter">
   <Font ss:FontName="Calibri" ss:Size="11"/>
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
   </Borders>
  </Style>
  <Style ss:ID="Number">
   <Font ss:FontName="Calibri" ss:Size="11"/>
   <NumberFormat ss:Format="#,##0"/>
   <Alignment ss:Horizontal="Right" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CCCCCC"/>
   </Borders>
  </Style>
  <Style ss:ID="TotalLabel">
   <Font ss:FontName="Calibri" ss:Size="12" ss:Bold="1"/>
   <Alignment ss:Horizontal="Right" ss:Vertical="Center"/>
   <Interior ss:Color="#F0F4FF" ss:Pattern="Solid"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="2"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="2"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="2"/>
   </Borders>
  </Style>
  <Style ss:ID="TotalValue">
   <Font ss:FontName="Calibri" ss:Size="12" ss:Bold="1" ss:Color="#1E6FDB"/>
   <NumberFormat ss:Format="#,##0"/>
   <Alignment ss:Horizontal="Right" ss:Vertical="Center"/>
   <Interior ss:Color="#F0F4FF" ss:Pattern="Solid"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="2"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="2"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="2"/>
   </Borders>
  </Style>
 </Styles>
 <Worksheet ss:Name="Laporan Pendapatan">
  <Table>
   <Column ss:Width="40"/>
   <Column ss:Width="160"/>
   <Column ss:Width="130"/>
   <Column ss:Width="200"/>
   <Column ss:Width="200"/>
   <Column ss:Width="100"/>
   <Column ss:Width="100"/>
   <Column ss:Width="100"/>
   <Column ss:Width="120"/>
   <Column ss:Width="120"/>
   <Column ss:Width="150"/>
   <Row>
    <Cell ss:MergeAcross="10" ss:StyleID="Title"><Data ss:Type="String">LAPORAN PENDAPATAN - {{ strtoupper(\App\Models\Setting::get('business_name', 'LAUNDRY PRO')) }}</Data></Cell>
   </Row>
   <Row>
    <Cell ss:MergeAcross="10" ss:StyleID="Subtitle"><Data ss:Type="String">Periode: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</Data></Cell>
   </Row>
   <Row><Cell><Data ss:Type="String"></Data></Cell></Row>
   <Row>
    <Cell ss:StyleID="Header"><Data ss:Type="String">No</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">No. Resi</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Tanggal</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Pelanggan</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">No. HP</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Layanan</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Berat (kg)</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Durasi</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Metode Bayar</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Status Bayar</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Total (Rp)</Data></Cell>
   </Row>
   @foreach($orders as $order)
   @php $grandTotal += $order->total_price; @endphp
   <Row>
    <Cell ss:StyleID="CellCenter"><Data ss:Type="Number">{{ $no++ }}</Data></Cell>
    <Cell ss:StyleID="Cell"><Data ss:Type="String">{{ $order->order_code }}</Data></Cell>
    <Cell ss:StyleID="Cell"><Data ss:Type="String">{{ $order->created_at->format('d/m/Y H:i') }}</Data></Cell>
    <Cell ss:StyleID="Cell"><Data ss:Type="String">{{ $order->customer_name }}</Data></Cell>
    <Cell ss:StyleID="Cell"><Data ss:Type="String">{{ $order->customer_phone }}</Data></Cell>
    <Cell ss:StyleID="Cell"><Data ss:Type="String">{{ $order->service->name ?? '-' }}</Data></Cell>
    <Cell ss:StyleID="CellCenter"><Data ss:Type="Number">{{ $order->weight_kg }}</Data></Cell>
    <Cell ss:StyleID="Cell"><Data ss:Type="String">{{ $order->duration_option }}</Data></Cell>
    <Cell ss:StyleID="CellCenter"><Data ss:Type="String">{{ $order->payment_method }}</Data></Cell>
    <Cell ss:StyleID="CellCenter"><Data ss:Type="String">{{ $order->payment_status === 'paid' ? 'LUNAS' : ($order->payment_status === 'waiting_verification' ? 'VERIFIKASI' : 'BELUM BAYAR') }}</Data></Cell>
    <Cell ss:StyleID="Number"><Data ss:Type="Number">{{ $order->total_price }}</Data></Cell>
   </Row>
   @endforeach
   <Row><Cell><Data ss:Type="String"></Data></Cell></Row>
   <Row>
    <Cell ss:MergeAcross="9" ss:StyleID="TotalLabel"><Data ss:Type="String">TOTAL PENDAPATAN:</Data></Cell>
    <Cell ss:StyleID="TotalValue"><Data ss:Type="Number">{{ $grandTotal }}</Data></Cell>
   </Row>
   <Row><Cell><Data ss:Type="String"></Data></Cell></Row>
   <Row>
    <Cell ss:MergeAcross="10" ss:StyleID="Subtitle"><Data ss:Type="String">Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</Data></Cell>
   </Row>
  </Table>
 </Worksheet>
</Workbook>
