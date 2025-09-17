<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\Admin\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = ContactService::getAll();
        return  HttpResponseHelper::successResponse("successfully show contact information", $contacts, 200);
    }
    //    store 
    public function store(Request $request)
    {
        $contact= ContactService::store($request);
        return   HttpResponseHelper::successResponse("বার্তা সফলভাবে পাঠানো হয়েছে! শীঘ্রই যোগাযোগ করব", $contact, 200);
    }
    // single contact
    public function show($id)
    {
        $contact= ContactService::show($id);
        return   HttpResponseHelper::successResponse("successfully fetch single contact list", $contact, 200);
    }
    // update blog
    public function update(Request $request, $id)
    {
        $contact= ContactService::update($request, $id);
        return   HttpResponseHelper::successResponse("Update contact successfully", $contact, 200);
    }
    // delete blog
    public function destroy($id)
    {
        ContactService::destroy($id);
        return   HttpResponseHelper::successResponse("Delete contact successfully", null, 200);
    }
}
