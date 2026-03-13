<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Category;
use App\Models\Item;
use App\Models\Document;
use App\Models\DocumentRow;

use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;

class DocumentController extends Controller
{

    public function index()
    {
        $categories = Category::pluck('name');

        return view('documents.sheet', compact('categories'));
    }

    public function categories()
    {
        return response()->json(
            Category::pluck('name')
        );
    }

    public function items($category)
    {
        $cat = Category::where('name', $category)->first();

        if (!$cat) {
            return response()->json([]);
        }

        return response()->json(
            Item::where('category_id', $cat->id)->pluck('name')
        );
    }

    public function store(Request $request)
    {
        $data = $request->json()->all();

        $rows = $data['rows'] ?? [];
        $municipality = $data['municipality'] ?? null;

        $document = Document::create([
            'title' => 'Generated Document',
            'municipality' => $municipality
        ]);

        foreach ($rows as $row) {

            if (empty($row[0])) {
                continue;
            }

            $category = Category::firstOrCreate([
                'name' => $row[0]
            ]);

            $item = Item::firstOrCreate(
                [
                    'name' => $row[1] ?? ''
                ],
                [
                    'category_id' => $category->id
                ]
            );

            DocumentRow::create([
                'document_id' => $document->id,
                'category_id' => $category->id,
                'name' => $row[1] ?? '',
                'qty' => $row[2] ?? 0,
                'price' => $row[3] ?? 0,
                'total' => $row[4] ?? 0
            ]);
        }

        return response()->json([
            'success' => true,
            'document_id' => $document->id
        ]);
    }

    public function export($id,$type)
    {

        $document = Document::findOrFail($id);

        $rows = DocumentRow::with('category')
            ->where('document_id',$id)
            ->get();

        $grandTotal = $rows->sum('total');

        if($type == "pdf"){

            $pdf = Pdf::loadView('documents.pdf',[
                'document'=>$document,
                'rows'=>$rows,
                'grandTotal'=>$grandTotal
            ]);

            return $pdf->download('document_'.$id.'.pdf');
        }


        if($type == "docx"){

            $phpWord = new PhpWord();
            $section = $phpWord->addSection();

            $section->addText("National Irrigation Administration");
            $section->addText("Municipality: ".$document->municipality.", Pangasinan");
            $section->addTextBreak();

            foreach($rows as $row){

                $section->addText(
                    $row->category->name." | ".
                    $row->name." | ".
                    $row->qty." | ".
                    $row->price." | ".
                    $row->total
                );

            }

            $file = storage_path("app/document_$id.docx");

            $phpWord->save($file,"Word2007");

            return response()->download($file);
        }


        if($type == "excel"){

            $data = [];

            foreach($rows as $row){

                $data[]=[
                    'Category'=>$row->category->name,
                    'Item'=>$row->name,
                    'Qty'=>$row->qty,
                    'Price'=>$row->price,
                    'Total'=>$row->total
                ];

            }

            return Excel::download(new \App\Exports\ArrayExport($data),'document_'.$id.'.xlsx');

        }


        if($type == "jpg"){

            $pdf = Pdf::loadView('documents.pdf',[
                'document'=>$document,
                'rows'=>$rows,
                'grandTotal'=>$grandTotal
            ]);

            $file = storage_path("app/doc_$id.pdf");

            $pdf->save($file);

            return response()->download($file);
        }

    }
}
