<?php

namespace App\Http\Controllers\RetailFlow;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\ProductRetailFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Elibyy\TCPDF\TCPDF;

class ProductRetailFlowController extends Controller
{
    public function index()
    {
        $products = ProductRetailFlow::where('company_id', Auth::user()->company_id)->get();
        return response()->json([
            'status' => 'success',
            'products' => $products
        ], 200);
    }

    public function store(Request $request)
    {
        try {

            if (Auth::user()->system_type === "realEstate" || Auth::user()->system_type === "retail") {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'price' => 'required|numeric',
                    'net_profit' => 'required|numeric',
                    'wholesale_price' => 'required|numeric',
                    'quantity' => 'required|integer',
                    'category' => 'required|string|max:255',
                    'additional_costs' => 'nullable|numeric',
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                    ], 422);
                }
                $product =   ProductRetailFlow::create([
                    'company_id' => Auth::user()->company_id,
                    'name' => $request->name,
                    'price' => $request->price,
                    'net_profit' => $request->net_profit,
                    'wholesale_price' => $request->wholesale_price,
                    'quantity' => $request->quantity,
                    'category' => $request->category,
                    'additional_costs' => $request->additional_costs ?? 0,
                ]);
                if ($product->quantity < 5) {
                    Notification::create([
                        'title' => "المنتج  {$product->name} على وشك النفاذ",
                        "message" => "كمية {$product->name} اقل من خمسة ",
                        "company_id" => $product->company_id,
                    ]);
                }
            } else if (Auth::user()->system_type === "services" || Auth::user()->system_type ===  "education" || Auth::user()->system_type ===  "travels") {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'price' => 'required|numeric',
                    'net_profit' => 'required|numeric',
                    'wholesale_price' => 'required|numeric',
                    'category' => 'nullable|string|max:255',
                    'additional_costs' => 'nullable|numeric',
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                    ], 422);
                }
                $product =   ProductRetailFlow::create([
                    'company_id' => Auth::user()->company_id,
                    'name' => $request->name,
                    'price' => $request->price,
                    'net_profit' => $request->net_profit,
                    'wholesale_price' => $request->wholesale_price,
                    'category' => $request->category,
                    'additional_costs' => $request->additional_costs ?? 0,
                ]);
            } else if (Auth::user()->system_type === "delivery") {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'price' => 'required|numeric',
                    'net_profit' => 'required',
                    'wholesale_price' => 'required|string',
                    'quantity' => 'required|string',
                    'category' => 'nullable|string|max:255',
                    'additional_costs' => 'nullable|numeric',
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                    ], 422);
                }
                $product =   ProductRetailFlow::create([
                    'company_id' => Auth::user()->company_id,
                    'name' => $request->name,
                    'price' => $request->price,
                    'net_profit' => $request->net_profit,
                    'wholesale_price' => $request->wholesale_price,
                    'quantity' => $request->quantity,
                    'category' => $request->category,
                    'additional_costs' => $request->additional_costs ?? 0,
                ]);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Product created successfully'
        ], 200);
    }


    public function update(Request $request,  $id)
    {

        if (Auth::user()->system_type === "realEstate" || Auth::user()->system_type ===  "retail") {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'price' => 'required|numeric',
                'net_profit' => 'required|numeric',
                'wholesale_price' => 'required|numeric',
                'quantity' => 'required|integer',
                'category' => 'nullable|string|max:255',
                'additional_costs' => 'nullable|numeric',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }
            $product = ProductRetailFlow::find($id);
            $product->update([
                'company_id' => Auth::user()->company_id,
                'name' => $request->name,
                'price' => $request->price,
                'net_profit' => $request->net_profit,
                'wholesale_price' => $request->wholesale_price,
                'quantity' => $request->quantity,
                'category' => $request->category,
                'additional_costs' => $request->additional_costs ?? 0,
            ]);
            if ($product->quantity < 5) {
                Notification::create([
                    'title' => "المنتج  {$product->name} على وشك النفاذ",
                    "message" => "كمية {$product->name} اقل من خمسة ",
                    "company_id" => $product->company_id,
                ]);
            }
        } else if (Auth::user()->system_type === "services" || Auth::user()->system_type ===  "education" || Auth::user()->system_type ===  "travels") {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'price' => 'required|numeric',
                'net_profit' => 'required|numeric',
                'wholesale_price' => 'required|numeric',
                'category' => 'nullable|string|max:255',
                'additional_costs' => 'nullable|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }
            $product = ProductRetailFlow::find($id);
            $product->update([
                'company_id' => Auth::user()->company_id,
                'name' => $request->name,
                'price' => $request->price,
                'net_profit' => $request->net_profit,
                'wholesale_price' => $request->wholesale_price,
                'category' => $request->category,
                'additional_costs' => $request->additional_costs ?? 0,
            ]);
        } else if (Auth::user()->system_type === "delivery") {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'price' => 'required|numeric',
                'net_profit' => 'required|numeric',
                'wholesale_price' => 'required|string',
                'quantity' => 'required|string',
                'category' => 'nullable|string|max:255',
                'additional_costs' => 'nullable|',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }
            $product = ProductRetailFlow::find($id);
            $product->update([
                'company_id' => Auth::user()->company_id,
                'name' => $request->name,
                'price' => $request->price,
                'net_profit' => $request->net_profit,
                'wholesale_price' => $request->wholesale_price,
                'quantity' => $request->quantity,
                'category' => $request->category,
                'additional_costs' => $request->additional_costs ?? 0,
            ]);
        }
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Product updated successfully'
        ], 200);
    }

    public function destroy($id)
    {
        $product = ProductRetailFlow::find($id);
        $product->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Product deleted successfully'
        ], 200);
    }



        public function exportPDF()
        {
            $products = ProductRetailFlow::where('company_id', Auth::user()->company_id)->get();
            $user = Auth::user();

            $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);

            $pdf->SetCreator('Your System');
            $pdf->SetAuthor('Your Name');

            $systemTitles = [
                "retail" => "تقرير المنتجات",
                "services" => "تقرير الخدمات",
                "education" => "تقرير التعليم",
                "realEstate" => "تقرير العقارات",
                "delivery" => "تقرير الطلبات",
                "travels" => "تقرير الرحلات"
            ];

            $title = $systemTitles[$user->system_type] ?? "تقرير المنتجات";
            $pdf->SetTitle($title);
            $pdf->SetSubject($title);

            $pdf->AddPage();
            $pdf->SetFont('dejavusans', '', 12);

            $nameColumnTitle = "";
            $quantityColumnTitle = "";
            $priceColumnTitle = "";
            $wholesaleColumnTitle = "";

            switch ($user->system_type) {
                case "services":
                    $nameColumnTitle = "اسم الخدمة";
                    $quantityColumnTitle = "";
                    $priceColumnTitle = "سعر الخدمة";
                    $wholesaleColumnTitle = "تكلفة الخدمة";
                    break;
                case "education":
                    $nameColumnTitle = "اسم الدورة";
                    $quantityColumnTitle = "";
                    $priceColumnTitle = "سعر الدورة";
                    $wholesaleColumnTitle = "تكلفة الدورة";
                    break;
                case "realEstate":
                    $nameColumnTitle = "اسم العقار";
                    $quantityColumnTitle = "الكمية";
                    $priceColumnTitle = "سعر البيع";
                    $wholesaleColumnTitle = "سعر الشراء";
                    break;
                case "delivery":
                    $nameColumnTitle = "اسم الطلب";
                    $quantityColumnTitle = "حالة الطلب";
                    $priceColumnTitle = "سعر الطلب";
                    $wholesaleColumnTitle = "عنوان الطلب";
                    break;
                case "travels":
                    $nameColumnTitle = "اسم الرحلة";
                    $quantityColumnTitle = "";
                    $priceColumnTitle = "سعر الرحلة";
                    $wholesaleColumnTitle = "تكلفة الرحلة";
                    break;
                default: // retail
                    $nameColumnTitle = "اسم المنتج";
                    $quantityColumnTitle = "الكمية";
                    $priceColumnTitle = "سعر البيع";
                    $wholesaleColumnTitle = "سعر الجملة";
            }

            $html = '<h1 style="text-align:center; font-family:dejavusans;">' . $title . '</h1>';
            $html .= '<p style="text-align:center;">تاريخ التقرير: ' . date('Y-m-d') . '</p>';

            $html .= '<table dir="rtl" border="1" cellpadding="5" style="width:100%; border-collapse:collapse; direction:rtl; text-align:right; font-family:dejavusans;">';
            $html .= "<thead><tr>
                    <th>#</th>
                    <th>$nameColumnTitle</th>
                    <th>التصنيف</th>";

            if (!empty($quantityColumnTitle)) {
                $html .= "<th>$quantityColumnTitle</th>";
            }

            $html .= "
                    <th>$priceColumnTitle</th>
                    <th>$wholesaleColumnTitle</th>
                    <th>مصاريف اضافية</th>
                    <th>صافي الأرباح</th>

                    </tr></thead>";

            $html .= '<tbody>';

            foreach ($products as $index => $product) {
                $html .= '<tr>
                        <td>' . ($index + 1) . '</td>
                        <td>' . $product->name . '</td>
                        <td>' . ($product->category ?? 'غير محدد') . '</td>';

                if (!empty($quantityColumnTitle)) {
                    $html .= '<td>' . $product->quantity . '</td>';
                }

                $html .= '
                        <td>' . number_format($product->price, 2) . '</td>
                        <td>' . ($user->system_type === "delivery" ? $product->wholesale_price : number_format($product->wholesale_price, 2)) . '</td>
                        <td>' . number_format($product->additional_costs, 2) . '</td>
                        <td>' . number_format($product->net_profit, 2) . '</td>
                        <td>' . $product->created_at->format('Y-m-d') . '</td>
                        </tr>';
            }

            $html .= '</tbody></table>';

            $pdf->writeHTML($html, true, false, true, false, '');

            $fileName = str_replace(' ', '_', $title) . '.pdf';
            $pdf->Output($fileName, 'D');

            exit;
        }

        public function exportExcel()
        {
            $user = Auth::user();
            $products = ProductRetailFlow::where('company_id', $user->company_id)->get();

            $fileNames = [
                "retail" => "المنتجات",
                "services" => "الخدمات",
                "education" => "الدورات",
                "realEstate" => "العقارات",
                "delivery" => "الطلبات",
                "travels" => "الرحلات"
            ];

            $fileName = ($fileNames[$user->system_type] ?? "المنتجات") . '_' . date('Y-m-d') . '.xlsx';

            $nameColumnTitle = "";
            $quantityColumnTitle = "";
            $priceColumnTitle = "";
            $wholesaleColumnTitle = "";

            switch ($user->system_type) {
                case "services":
                    $nameColumnTitle = "اسم الخدمة";
                    $quantityColumnTitle = "";
                    $priceColumnTitle = "سعر الخدمة";
                    $wholesaleColumnTitle = "تكلفة الخدمة";
                    break;
                case "education":
                    $nameColumnTitle = "اسم الدورة";
                    $quantityColumnTitle = "";
                    $priceColumnTitle = "سعر الدورة";
                    $wholesaleColumnTitle = "تكلفة الدورة";
                    break;
                case "realEstate":
                    $nameColumnTitle = "اسم العقار";
                    $quantityColumnTitle = "الكمية";
                    $priceColumnTitle = "سعر البيع";
                    $wholesaleColumnTitle = "سعر الشراء";
                    break;
                case "delivery":
                    $nameColumnTitle = "اسم الطلب";
                    $quantityColumnTitle = "حالة الطلب";
                    $priceColumnTitle = "سعر الطلب";
                    $wholesaleColumnTitle = "عنوان الطلب";
                    break;
                case "travels":
                    $nameColumnTitle = "اسم الرحلة";
                    $quantityColumnTitle = "";
                    $priceColumnTitle = "سعر الرحلة";
                    $wholesaleColumnTitle = "تكلفة الرحلة";
                    break;
                default: // retail
                    $nameColumnTitle = "اسم المنتج";
                    $quantityColumnTitle = "الكمية";
                    $priceColumnTitle = "سعر البيع";
                    $wholesaleColumnTitle = "سعر الجملة";
            }

            $spreadsheet = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
                <Workbook xmlns=\"urn:schemas-microsoft-com:office:spreadsheet\"
                        xmlns:x=\"urn:schemas-microsoft-com:office:excel\"
                        xmlns:ss=\"urn:schemas-microsoft-com:office:spreadsheet\"
                        xmlns:html=\"http://www.w3.org/TR/REC-html40\">
                <Worksheet ss:Name=\"" . ($fileNames[$user->system_type] ?? "المنتجات") . "\">
                <Table>
                <Row>
                    <Cell><Data ss:Type=\"String\">#</Data></Cell>
                    <Cell><Data ss:Type=\"String\">{$nameColumnTitle}</Data></Cell>
                    <Cell><Data ss:Type=\"String\">التصنيف</Data></Cell>";

            if (!empty($quantityColumnTitle)) {
                $spreadsheet .= "<Cell><Data ss:Type=\"String\">{$quantityColumnTitle}</Data></Cell>";
            }

            $spreadsheet .= "
                    <Cell><Data ss:Type=\"String\">{$priceColumnTitle}</Data></Cell>
                    <Cell><Data ss:Type=\"String\">{$wholesaleColumnTitle}</Data></Cell>
                    <Cell><Data ss:Type=\"String\">مصاريف اضافية</Data></Cell>
                    <Cell><Data ss:Type=\"String\">صافي الأرباح</Data></Cell>
                    <Cell><Data ss:Type=\"String\">تاريخ الإنشاء</Data></Cell>
                </Row>";

            foreach ($products as $index => $product) {
                $spreadsheet .= "
                <Row>
                    <Cell><Data ss:Type=\"Number\">" . ($index + 1) . "</Data></Cell>
                    <Cell><Data ss:Type=\"String\">{$product->name}</Data></Cell>
                    <Cell><Data ss:Type=\"String\">" . ($product->category ?? 'غير محدد') . "</Data></Cell>";

                if (!empty($quantityColumnTitle)) {
                    $quantityValue = $user->system_type === "delivery" ?
                        "<Data ss:Type=\"String\">{$product->quantity}</Data>" :
                        "<Data ss:Type=\"Number\">{$product->quantity}</Data>";

                    $spreadsheet .= "<Cell>{$quantityValue}</Cell>";
                }

                $wholesaleValue = $user->system_type === "delivery" ?
                    "<Data ss:Type=\"String\">{$product->wholesale_price}</Data>" :
                    "<Data ss:Type=\"Number\">{$product->wholesale_price}</Data>";

                $spreadsheet .= "
                    <Cell><Data ss:Type=\"Number\">{$product->price}</Data></Cell>
                    <Cell>{$wholesaleValue}</Cell>
                    <Cell><Data ss:Type=\"Number\">{$product->additional_costs}</Data></Cell>
                    <Cell><Data ss:Type=\"Number\">{$product->net_profit}</Data></Cell>
                    <Cell><Data ss:Type=\"String\">{$product->created_at->format('Y-m-d')}</Data></Cell>
                </Row>";
            }

            $spreadsheet .= "
                </Table>
                </Worksheet>
                </Workbook>";

            $headers = [
                'Content-Type' => 'application/vnd.ms-excel',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ];

            return response($spreadsheet, 200, $headers);
        }
}
