<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SynchWithHr extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hr:synch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize HR Staff and Departments with records on phonebill';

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
     Log::info("===============START SYNCH DEPARTMENTS ". Carbon::now());
     $webservice_base_url = env('WEBSERVICE_BASEURL', null);
     $response = file_get_contents($webservice_base_url.'/department/getAllDepartments');

     if(json_decode($response, true) != null){
        $department_records = json_decode($response, true);
        Log::info("Found ".count($department_records)." Departments");
        foreach ($department_records as $department_record) {
            try {
                $department_short_name = trim($department_record['shortName']);
                $department_name = trim($department_record['name']);
                Department::updateOrCreate(['department_short_name'=>$department_short_name],['department_name'=>$department_name]);
            } catch (\Exception $e) {
                        Log::error($e->getMessage()); //Log Cron
                    }
                }


            }else{
                Log::error("Failed to JSON DECODE Departments"); //Log Cron
            }
            Log::info("===============END SYNCH DEPARTMENTS ". Carbon::now());




            Log::info("===============START FETCH STAFF FROM HR ". Carbon::now());
            $webservice_base_url = env('WEBSERVICE_BASEURL', null);
            $response = file_get_contents($webservice_base_url.'/staff/getAllStaff');
            if(json_decode($response, true) != null){
                $staff_records = json_decode($response, true);
                Log::info(count($staff_records) . " Staff found");
                foreach ($staff_records as $staff) {
                    $department_short_name = trim($staff['departmentShortName']);
                    $department = Department::where('department_short_name',$department_short_name)->first();
                    if($department){
                       $username = trim($staff['username']);
                       $email = trim($staff['email']);

                       if(isset($username) && (null == $email)){
                            $email = $username.'@strathmore.edu';
                       }

                       if((null == $username) && isset($email)){
                            $username = explode("@", $email)[0];
                       }

                       $staff_number = trim($staff['employeeNo']);
                       $name =  str_replace(",","",trim($staff['names']));
                       $department_key = intval($department->department_id);
                       try {
                        User::where('username',$username)->update([
                            'staff_number'=>$staff_number,
                            'name'=>$name,
                            'email'=>$email,
                            'department_key'=>$department_key
                        ]);

                    }  catch (\Exception $e) {
                        Log::error($e->getMessage()); //Log Cron
                    }
                }else{
                        Log::error("No Department set for ".trim($staff['username'])); //Log Cron
                    }


                }
            }else{
                Log::error("Failed to JSON DECODE Staff"); //Log Cron
            }
            Log::info("===============END FETCH STAFF FROM HR ". Carbon::now());


        }
    }
