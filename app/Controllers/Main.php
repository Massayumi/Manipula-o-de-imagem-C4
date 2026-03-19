<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Main extends BaseController
{
    public function upload()
    {
        return view('upload');
    }

    public function upload_submit()
    {
       //upload image
       $file = $this->request->getFile('file_name');
       $file->move('assets/uploads');

       $input_file = 'assets/uploads/' . $file->getName();
       $output_file = 'assets/uploads/' . time(). '_' . $file->getName();

       //change image quality
       //$this->_image_quality($input_file, $output_file, 70);

       // crop image
       //$this->_image_crop($input_file, $output_file, 200, 200, 0, 0);
       //$this->_image_crop($input_file, $output_file, 200, 200, 100, 100);

       //resize image
       //$this->_image_resize($input_file, $output_file, 200, 200);

       //rotataion
       //$this->_image_rotate($input_file, $output_file, 90);
       //$this->_image_rotate($input_file, $output_file, 270);

       //fit image
        //$this->_fit_image($input_file, $output_file, 200, 200, 'center');
        //$this->_fit_image($input_file, $output_file, 200, 200, 'right');

        //convet image
        // $format = 'jpg'; // Change to 'png' or 'gif' as needed
        // $output_file = 'assets/uploads/' . time() . '_' . $file->getName() . '.' . $format;
        // $this->_convert_image($input_file, $output_file, $format);

        //flatten image
        //$this->_flatten_image($input_file, $output_file);

        //flip image
        //$this->_flip_image($input_file, $output_file, 'vertical');

        //watermark image
        $watermark_text = 'Sample Watermark';
        $watermark_options = [
            'color' => '#000000',
            'opacity' => 0.5,
            'hAlign' => 'center',
            'vAlign' => 'bottom',
            'fontSize' => 5,
        ];
        $this->_watermark_image($input_file, $output_file, $watermark_text, $watermark_options);

       //display image
       $data = [
           'input_file' => $input_file,
           'output_file' => $output_file
       ];

       return view('display', $data);
    }

    private function _image_quality($input_file, $output_file, $quality)
    {
        //load image manipulator
        $image_manipulator = \Config\Services::image();
        
        //change imagem quality
        $image_manipulator->withFile($input_file)->save($output_file, $quality);
        
    }
    private function _image_crop($input_file, $output_file, $width, $height, $x_axis, $y_axis)
    {
        //load image manipulator
        $image_manipulator = \Config\Services::image();
        
        //crop image
        $image_manipulator->withFile($input_file)->crop($width, $height, $x_axis, $y_axis)
        ->save($output_file);
        
    }
    private function _image_resize($input_file, $output_file, $width, $height)
    {
        //load image manipulator
        $image_manipulator = \Config\Services::image();
        
        //resize image
        $image_manipulator->withFile($input_file)->resize($width, $height, true)
        ->save($output_file);
        
    }
    private function _image_rotate($input_file, $output_file, $rotation)
    {
        //load image manipulator
        $image_manipulator = \Config\Services::image();
        
        //rotate image
        $image_manipulator->withFile($input_file)->rotate($rotation)
        ->save($output_file);
        
    }
    private function _fit_image($input_file, $output_file,  $width, $height,$aling)
    {
        //load image manipulator
        $image_manipulator = \Config\Services::image();
        
        //rotate image
        $image_manipulator->withFile($input_file)->fit( $width, $height,$aling)
        ->save($output_file);
        
    }
    private function _convert_image($input_file, $output_file,  $format)
    {
        //load image manipulator
        $image_manipulator = \Config\Services::image();

        $available_formats = [
            'jpg' => IMAGETYPE_JPEG,
            'png' => IMAGETYPE_PNG,
            'gif' => IMAGETYPE_GIF,
        ];
        
        //rotate image
        $image_manipulator->withFile($input_file)->convert($available_formats[$format])
        ->save($output_file);
        
    }
    private function _flatten_image($input_file, $output_file)
    {
        //load image manipulator
        $image_manipulator = \Config\Services::image();

        $image_manipulator->withFile($input_file)->flatten() //white background
        ->save($output_file);
        
        //flatten image
        // $image_manipulator->withFile($input_file)->flatten(128,128,128)
        // ->save($output_file);
        
    }

    private function _flip_image($input_file, $output_file, $direction)
    {
        //load image manipulator
        $image_manipulator = \Config\Services::image();

        $image_manipulator->withFile($input_file)->flip() 
        ->save($output_file);
        
        
    }

     private function _watermark_image($input_file, $output_file, $watermark_text, $watermark_optio)
     {
   
        //load image manipulator
        $image_manipulator = \Config\Services::image();

        $image_manipulator->withFile($input_file)->text($watermark_text, $watermark_optio)
        ->save($output_file);
        
        
    }

}
