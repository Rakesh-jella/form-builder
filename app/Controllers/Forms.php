<?php

namespace App\Controllers;

use App\Models\FormModel;


class Forms extends BaseController
{

    protected $formModel;



    public function __construct()
    {
        $this->formModel = new FormModel();
    }


    protected function getPageTitle()
    {
        return "Dynamic Form Builder";
    }
    

    public function index()
    {

        $data['forms'] = $this->formModel->findAll();


        // Calling overridden function

        $data['pageName'] = $this->getPageName();


        return view('forms/index', $data);

    }


    public function create()
    {
        return view('forms/create');
    }



    public function store()
    {

        $rules = [

            'title' => [
                'label'=>'Form Title',
                'rules'=>'required|min_length[3]|max_length[100]'
            ],


            'description'=>[
                'label'=>'Description',
                'rules'=>'permit_empty|max_length[500]'
            ],


            'status'=>[
                'label'=>'Status',
                'rules'=>'required|in_list[Draft,Published]'
            ]

        ];



        if(!$this->validate($rules))
        {

            return view('forms/create',[
                'validation'=>$this->validator
            ]);

        }



        $data=[

            'title'=>$this->request->getPost('title'),

            'description'=>$this->request->getPost('description'),

            'status'=>$this->request->getPost('status')

        ];



        if($this->formModel->insert($data))
        {

            return redirect()
                ->to('/forms')
                ->with('success','Form created successfully.');

        }



        return redirect()
            ->back()
            ->withInput()
            ->with('error','Unable to create form.');

    }

    public function edit($id)
{
    $data['form'] = $this->formModel->find($id);

    if (!$data['form']) {
        return redirect()->to('/forms')->with('error', 'Form not found.');
    }

    return view('forms/edit', $data);
}

public function update($id)
{
    $rules = [
        'title' => 'required|min_length[3]|max_length[100]',
        'description' => 'permit_empty|max_length[500]',
        'status' => 'required|in_list[Draft,Published]'
    ];

    if (!$this->validate($rules)) {
        return view('forms/edit', [
            'form' => $this->formModel->find($id),
            'validation' => $this->validator
        ]);
    }

    $this->formModel->update($id, [
        'title' => $this->request->getPost('title'),
        'description' => $this->request->getPost('description'),
        'status' => $this->request->getPost('status')
    ]);

    return redirect()->to('/forms')
                     ->with('success', 'Form updated successfully.');
}


public function delete($id)
{
    if (!$this->formModel->find($id)) {
        return redirect()->to('/forms')
                         ->with('error', 'Form not found.');
    }

    $this->formModel->delete($id);

    return redirect()->to('/forms')
                     ->with('success', 'Form deleted successfully.');
}

public function show($id)
{
    $data['form'] = $this->formModel->find($id);

    if (!$data['form']) {
        return redirect()->to('/forms');
    }

    return view('forms/show', $data);
}

public function builder($id)
{
    $data['form'] = $this->formModel->find($id);

    if (!$data['form']) {
        return redirect()->to('/forms');
    }

    return view('forms/builder', $data);
}

public function responses($id)
{
    $data['form'] = $this->formModel->find($id);

    if (!$data['form']) {
        return redirect()->to('/forms');
    }

    // Later fetch submitted responses here
    $data['responses'] = [];

    return view('forms/responses', $data);
}



}