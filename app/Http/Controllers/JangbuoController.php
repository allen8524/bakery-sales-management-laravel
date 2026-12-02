<?php

namespace App\Http\Controllers;

use App\Http\Requests\LedgerMovementRequest;
use App\Models\Product;
use App\Models\Jangbu;

class JangbuoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
		$data['tmp'] = $this->qstring();
		
		$text1 = request('text1');
		if (!$text1) $text1=date("Y-m-d");
		
		$data['text1'] = $text1;
		$data['list'] = $this->getlist($text1);
		return view('jangbuo.index', $data);
    }

	public function getlist( $text1 )
	{
		$result = Jangbu::leftjoin('products', 'jangbus.products_id', '=', 'products.id')->
		select('jangbus.*','products.name as product_name')->
			where('jangbus.io', '=', 1)->
			where('jangbus.writeday', '=', $text1)->
			orderby('jangbus.id','desc')->
			paginate(5)->appends( ['text1' => $text1] );
			
		return $result;
	}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
		$data['list']=$this->getlist_product();
		
		$data['tmp'] = $this->qstring();
        return view('jangbuo.create', $data);
    }
	
	public function getlist_product()
	{
		$result = Product::orderby('name')->get();
		return $result;
	}

    /**
     * Store a newly created resource in storage.
     */
    public function store(LedgerMovementRequest $request)
    {
		Jangbu::create($request->movement());
		
		$tmp = $this->qstring();
		return redirect('jangbuo' . $tmp);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
		$data['tmp'] = $this->qstring();
		
        $data['row'] = Jangbu::leftjoin('products','jangbus.products_id','=','products.id')->
			select('jangbus.*', 'products.name as product_name')->
			where('jangbus.io', 1)->findOrFail($id);
		return view('jangbuo.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
		$data['list']=$this->getlist_product();
		
		$data['tmp'] = $this->qstring();	
        $data['row'] = Jangbu::where('io', 1)->findOrFail($id);
		return view('jangbuo.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LedgerMovementRequest $request, $id)
    {
		Jangbu::where('io', 1)->findOrFail($id)->update($request->movement());
		
		$tmp = $this->qstring();
		return redirect('jangbuo' . $tmp);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Jangbu::where('io', 1)->findOrFail($id)->delete();
		
		$tmp = $this->qstring();
		return redirect('jangbuo' . $tmp);
    }
	
	public function qstring()
	{
		$query = [];
		if (request()->filled('text1')) {
			$query['text1'] = request('text1');
		}
		$query['page'] = request('page') ?: '1';

		return '?' . http_build_query($query);
	}
}
