<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\PhonebillLog;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GenerateKualiIntegrationFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kuali:generatefiles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate .data,.recon & .done files required for kuali Integration';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
      parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

     Log::info("======================================================");
     Log::info(date("d-m-Y").": Generating KUALI integration file");
     $file_path = storage_path()."/kuali";
     Log::info("Files will be stored locally at: ".$file_path);
     Log::info("Getting Department to Credit  ...");
       $dept_id = env('KUALI_CREDIT_DEPTID', 23); //ICTS
       $cr_dept = Department::find($dept_id);
       if(is_null($cr_dept)){
        Log::error('Faileduse App\Department; to get the Department to credit. Usualy, this is the Administration Services Department. Operation will exit');
        return;
      }
      Log::info("Found :".$cr_dept->department_name);
      if(is_null($cr_dept->department_kuali_chart_account_code) || is_null($cr_dept->department_kuali_account) || is_null($cr_dept->department_kuali_object_code)){
        Log::error('Department to credit is missing CHART OF ACCOUNT,ACCOUNT, OR OBJECT CODE');
        return;
      }
      $gen_past_periods = env('KUALI_GEN_PAST_FISCAL_MONTHS',false);
      if($gen_past_periods){
        Log::info("Generating kuali Integration files for Previous Fiscal Months");
        $envperiods = env('KUALI_PAST_FISCAL_MONTHS',null);
        if(is_null($envperiods)){
          Log::error('No Fiscal Months Specified');
          return;
        }
        Log::info('Fiscal Months Found :'.$envperiods);
        $fiscal_month_dates_array = explode(',', $envperiods);
        foreach ($fiscal_month_dates_array as $fiscal_month_date_el) {
          $fiscal_month_date = Carbon::parse($fiscal_month_date_el);
           $this->generate_kuali_integration_files($fiscal_month_date->year,$fiscal_month_date->month,$cr_dept);
        }

      }else{
        Log::info("Generating kuali Integration files for Current Fiscal Month");
        $fiscal_month_array = array(intval(date('m')));
        $fiscal_year = date('Y');
        foreach ($fiscal_month_array as $fiscal_month) {
        $this->generate_kuali_integration_files($fiscal_year,$fiscal_month,$cr_dept);
      }
      }

    }



    public function generate_kuali_integration_files($fiscal_year,$fiscal_month,$cr_dept){
        Log::info("Querying Departmental Invoices for FISCAL_MONTH:$fiscal_month & FISCAL_YEAR:$fiscal_year ...");
        $dept_invoices = PhonebillLog::groupBy('phonebill_log_departmet')
        ->with('department')
        ->where('phonebill_log_departmet','<>',1)//Default Department aka No Department
        ->where('phonebill_log_departmet','<>',11)//Climate Innovation Centre CIC
        ->whereRaw('MONTH(phonebill_log_calldate) = ?',[$fiscal_month])
        ->whereRaw('YEAR(phonebill_log_calldate) = ?',[$fiscal_year])
        ->select('phonebill_log_departmet',DB::raw('SUM(phonebill_log_cost) as amount'))
        ->get();
        Log::info("Found ".count($dept_invoices));

        Log::info("Creating data file ...");
        $file_path = storage_path()."/kuali";
        $file_name = "PhoneBill_".date("Ymd")."_".date("HiA");
        $full_data_file_path = $file_path."/".$file_name.".data";
        $data_file = fopen($full_data_file_path, "a") or die("Unable to open file at ". $full_data_file_path);
        Log::info("Done. Data File Created at :".$full_data_file_path);

        Log::info("Creating Recon file ...");
        $full_recon_file_path = $file_path."/".$file_name.".recon";
        $recon_file = fopen($full_recon_file_path, "a") or die("Unable to open file at ". $full_recon_file_path);
        Log::info("Done. Recon File Created at :".$full_recon_file_path);

        Log::info("Creating Done file ...");
        $full_done_file_path = $file_path."/".$file_name.".done";
        $done_file = fopen($full_done_file_path, "a") or die("Unable to open file at ". $full_done_file_path);
        fclose($done_file);
        Log::info("Done. Done File Created at :".$full_done_file_path);
        Log::info("Writing to Data file ...");

        $total_records = 0;
        $total_sum = 0;
        $documentNumber = $this->getDocNumber();
        foreach($dept_invoices as $invoice){
          $dept = $invoice->department;
          if(is_null($dept->department_kuali_chart_account_code) || is_null($dept->department_kuali_account) || is_null($dept->department_kuali_object_code)){
            Log::error("Department  $dept->department_name is missing CHART OF ACCOUNT,ACCOUNT, OR OBJECT CODE");
          }else{
           ++$total_records;
           $chart_of_acc = $this->getPadded($dept->department_kuali_chart_account_code,2," ");
           $acc_no = $this->getPadded($dept->department_kuali_account,7," ");
           $sub_acc_no = $this->getPadded("",5," ");
           $obj_code = $this->getPadded($dept->department_kuali_object_code,4," ");
           $sub_obj_code = $this->getPadded("",3," ");
           $balance_type_code = $this->getPadded("AC",2," ");
           $obj_type_code = $this->getPadded("",2," ");
           $fiscal_prd_code = $this->getZeroPadded($fiscal_month,2);
           $doc_type_code=$this->getPadded("AV",4," ");
           $sys_origin_code=$this->getPadded("PB",2," ");
           $fin_doc_no = $this->getPadded($documentNumber,14," ");
           $entry_sqnce_no = $this->getPadded("",5," ");
           $trans_description = $this->getPadded("TELEPHONE BILL :".$dept->department_short_name,40," ");
           $trans_amt = $this->getZeroPadded(number_format($invoice->amount,2,".",""),21);
           $debit_or_credit = "D";
           $trans_date = date("Y-m-d");
           $org_doc_no = $this->getPadded("",10," ");
           $proj_code = $this->getPadded("",10," ");
           $org_ref_id = $this->getPadded("",8," ");
           $ref_doc_type_code = $this->getPadded("",4," ");
           $ref_orig_code = $this->getPadded("",2," ");
           $ref_doc_no = $this->getPadded("",14," ");
           $reversal_date = $this->getPadded("",10," ");
           $encumb_updt_code = $this->getPadded("",1," ");
           $next_line = "\n";
           $total_sum += $invoice->amount;

              //Debit
           $debit_transaction = $fiscal_year.$chart_of_acc.$acc_no.$sub_acc_no.$obj_code.$sub_obj_code.$balance_type_code.$obj_type_code.$fiscal_prd_code.$doc_type_code.$sys_origin_code.$fin_doc_no.$entry_sqnce_no.$trans_description.$trans_amt.$debit_or_credit.$trans_date.$org_doc_no.$proj_code.$org_ref_id.$ref_doc_type_code.$ref_orig_code.$ref_doc_no.$reversal_date.$encumb_updt_code.$next_line;

              //Credit
           $cr_chart_of_acc = $this->getPadded($cr_dept->department_kuali_chart_account_code,2," ");
           $cr_acc_no = $this->getPadded($cr_dept->department_kuali_account,7," ");
           $cr_obj_code = $this->getPadded($cr_dept->department_kuali_object_code,4," ");
           $cr_debit_or_credit = "C";

           $credit_transaction = $fiscal_year.$cr_chart_of_acc.$cr_acc_no.$sub_acc_no.$cr_obj_code.$sub_obj_code.$balance_type_code.$obj_type_code.$fiscal_prd_code.$doc_type_code.$sys_origin_code.$fin_doc_no.$entry_sqnce_no.$trans_description.$trans_amt.$cr_debit_or_credit.$trans_date.$org_doc_no.$proj_code.$org_ref_id.$ref_doc_type_code.$ref_orig_code.$ref_doc_no.$reversal_date.$encumb_updt_code.$next_line;

           fwrite($data_file,$credit_transaction);
           fwrite($data_file,$debit_transaction);
         }

       }

       fclose($data_file);
       Log::info("Done! Data file closed");
       Log::info("Writing to Recon file ...");
        $total_recs = "c gl_entry_t ".$this->getZeroPadded($total_records * 2,10).";\n";
        $total_amt = "s trn_ldgr_entr_amt +".$this->getZeroPadded(number_format($total_sum * 2,2,".",""),21).";\n";
        Log::info("Found ".$total_recs. "Total Records, Totalling to  Ksh.".$total_amt);
        fwrite($recon_file,$total_recs);
        fwrite($recon_file,$total_amt);
        fwrite($recon_file,"e 02;\n");
        fclose($recon_file);
        Log::info("Done! Recon file closed");
        Log::info("======================================================");

        if(file_exists($full_data_file_path)){
          Log::info("Copying to Kuali File Path ....");
        //COPY TO KUALI PATH
        $this->copyToKualiPath($full_data_file_path);
        $this->copyToKualiPath($full_recon_file_path);
        $this->copyToKualiPath($full_done_file_path);
        Log::info("Done!");
        }
        sleep(60);
   }


   public function copyToKualiPath($local_file_path)
   {
    $file_array = explode("/", $local_file_path);
    $file_array_count = count($file_array);
    $filename = $file_array[$file_array_count-1];
    $kuali_file_path = env("KUALI_FILE_PATH",null);
    $kuali_file = $kuali_file_path."/".$filename;
    Log::info("Copying from ".$local_file_path." to >> ".$kuali_file.' ...');
    if(copy($local_file_path, $kuali_file)){
      Log::info('SUCCESS');
    }else{
      Log::info('FAILED');
    }
  }



  protected function getPadded($string,$length,$pad_str){
    return  str_pad(trim($string),$length,$pad_str,STR_PAD_RIGHT);
  }

  protected function getZeroPadded($string,$length){
    return  str_pad(trim($string),$length,"0",STR_PAD_LEFT);
  }

  protected function getDocNumber(){
    Log::info("Getting Next Document Number ...");
    $wsurl = env('KUALI_NEXT_DOC_NO_URL', null);
    $docno = file_get_contents($wsurl, false, stream_context_create(
      array(
        'ssl' => array(
          "verify_peer"=> false,
          "verify_peer_name"=> false))));

    $fin_doc_no = str_pad($docno,14," ",STR_PAD_RIGHT);
    Log::info("Found Document Number = ".$fin_doc_no);
    return $fin_doc_no ;
  }

}
