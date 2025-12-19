<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Department;
use App\Models\Directory;
use App\Models\StaffPin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ImportData extends Controller
{
    public function import_data($data_val)
    {

        switch ($data_val) {
            case 'departments':
                $wsurl = env('WEBSERVICE_BASEURL', null);
                $depts = json_decode(file_get_contents($wsurl.'/department/getAllDepartmentsExcludingSubDepartments'), true);
                foreach ($depts as $dept) {
                    $deptAbbr = trim($dept['shortName']);
                    $astDept = DB::connection('mysqlb')->select('SELECT * FROM dept WHERE dept_sname="'.$deptAbbr.'"');
                    if(count($astDept) == 1){
                        $localdept = (array)$astDept[0];
                        Department::create([
                            'department_short_name'=>trim($dept['shortName']),
                            'department_name'=>trim($dept['name']),
                            'department_kuali_chart_account_code'=>trim($localdept['dept_chartofacc']),
                            'department_kuali_account'=>trim($localdept['dept_acccode']),
                            'department_kuali_object_code'=>trim($localdept['dept_objcode'])
                        ]);

                    }else{
                        Department::create([
                            'department_short_name'=>trim($dept['shortName']),
                            'department_name'=>trim($dept['name']),
                        ]);
                    }

                }
                return count($depts)." Departments Created";
                break;
            case 'staff':
                //Get all staff
                /* $wsurl = env('WEBSERVICE_BASEURL', null);
                  $allstaff = json_decode(file_get_contents($wsurl.'/staff/getAllStaff'), true);
                  foreach ($allstaff as $astaf) {
                         $staff_number = $astaf['employeeNo'];
                         $username = trim($astaf['username']);
                         $fname = $astaf['firstName'];
                         $other_names = $astaf['middleName'];
                         $surname = $astaf['lastName'];
                         $name = $astaf['names'];
                         $departmentShortName = $astaf['departmentShortName'];
                         $email = $astaf['email'];

                         if($username){
                          $staff = DB::connection('mysqlb')->select('SELECT PIN FROM employee WHERE username="'.$username.'"');
                          if($staff){
                            $mstaff = (array)$staff[0];
                             if(null == $email){
                                  $email = $username.'@strathmore.edu';
                              }
                         $pin = trim($mstaff['PIN']);
                         //$isdisabled = trim($mstaff['isdisabled']);
                         $password = \Hash::make($email);
                        $department_id  =self::getDepartmentIDByShortName($departmentShortName);
                            DB::beginTransaction();
                          try{
                              //Create Staff
                             $user = User::create([
                              'name'=>$name,
                              'email'=>$email,
                              'username'=>$username,
                              'password'=>$password,
                              'staff_number'=>$staff_number,
                              'fname'=>$fname,
                              'other_names'=>$other_names,
                              'surname'=>$surname,
                              'department_key'=>$department_id
                              ]);
                              //Assign default Role: 3=User
                             $user->roles()->attach(3);
                              //Assign PIN
                             StaffPin::create(['staff_key'=>$user->id,'staff_pin'=>$pin]);
                             DB::commit();
                         }catch (\Exception $e) {
                          DB::rollBack();
                          Log::info($e->getMessage());
                      }
                          }else{
                            Log::info("No info for ".$username." in Asterisk");
                          }
                        }else{
                          Log::info("No username for ".$name." in Webservice");
                        }
                  }*/


                Log::info("==========================Getting all staff not in Webservice =================================");
                //Get available usernames
                $staff =  User::pluck('username')->toArray();
                $arrstr = "'" . implode ( "', '", $staff ) . "'";
                $aliens = DB::connection('mysqlb')->select('SELECT * FROM employee JOIN dept ON employee.Dept_ID=dept.Dept_ID WHERE username NOT IN ('.$arrstr.')');

                foreach ($aliens as $aliena) {
                    $alien = (array)$aliena;
                    $aUsername = trim($alien['username']);
                    $aSurname = trim($alien['Surname']);
                    $aFirst_Name = trim($alien['First_Name']);
                    $aOther_Names = trim($alien['Other_Names']);
                    $aName = $aFirst_Name." ".$aSurname." ".$aOther_Names;
                    $aEmail  = trim($alien['email']);
                    $aPIN  = trim($alien['PIN']);
                    // $aisdisabled = trim($alien['isdisabled']);
                    $departmentShortName = trim($alien['dept_sname']);
                    $department_id  =self::getDepartmentIDByShortName($departmentShortName);

                    $KuSER = explode("@", $aEmail);
                    if(count($KuSER) == 2){
                        $aUsername = $KuSER[0];
                    }else{
                        $aEmail = $aPIN."@strathmore.edu";
                    }

                    if( in_array($aUsername, ["N/A","","n/a"])){
                        $aUsername = $aPIN;
                    }

                    $aPassword = Hash::make($aPIN);
                    DB::beginTransaction();
                    try{
                        //Create Staff
                        $user = User::create([
                            'name'=>$aName,
                            'email'=>$aEmail,
                            'username'=>$aUsername,
                            'password'=>$aPassword,
                            'staff_number'=>str::random(6),
                            'fname'=>$aFirst_Name,
                            'other_names'=>$aOther_Names,
                            'surname'=>$aSurname,
                            'department_key'=>$department_id
                        ]);
                        //Assign default Role: 3=User
                        $user->roles()->attach(3);
                        //Assign PIN
                        StaffPin::create(['staff_key'=>$user->id,'staff_pin'=>$aPIN]);
                        DB::commit();
                    }catch (\Exception $e) {
                        DB::rollBack();
                        Log::info($e->getMessage());
                    }
                }

                return "Staff added Successfully";
                break;
            case "countries":
                $country_ws = "countries.json"; //File in public folder
                $countries = json_decode(file_get_contents($country_ws), true);
                if($countries){
                    foreach ($countries as $country) {
                        $country_name = trim($country['Name']);
                        $country_abbr = trim($country['Code']);
                        $country_flag = strtolower('<img src="flags/'.$country_abbr.'.png" />');
                        Country::create(['country_name'=>$country_name,'country_abbr'=>$country_abbr,'country_flag'=>$country_flag]);
                    }
                    return count($countries)." countries found";

                }else{
                    return "Could not find any data from  the Countries WEBSERVICE";
                }

                break;
            case "extensions":
                $extensions = DB::connection('mysqlc')->select('SELECT * FROM names JOIN departments_new ON names.dept_id=departments_new.dept_id');
                foreach ($extensions as $anextension) {
                    $extension = (array)$anextension;
                    $directory_name = trim($extension['surname'])." ".trim($extension['other_names']);
                    $directory_extension = trim($extension['ext']);
                    $departmentShortName = trim($extension['dept_sname']);

                    $department_id  =self::getDepartmentIDByShortName($departmentShortName);
                    Directory::create([
                        'directory_name'=>$directory_name,
                        'directory_department_key'=>$department_id,
                        'directory_extension'=>$directory_extension ]);
                }

                return "Added ".count($extensions)." extensions";
                break;
            case 'usernumbers':
                $wsurl = env('WEBSERVICE_BASEURL', null);
                $allstaff = json_decode(file_get_contents($wsurl.'/staff/getAllStaff'), true);
                foreach ($allstaff as $astaf) {
                    $staff_number = trim($astaf['employeeNo']);
                    $username = trim($astaf['username']);
                    $fname = $astaf['firstName'];
                    $other_names = $astaf['middleName'];
                    $surname = $astaf['lastName'];
                    $name = $astaf['names'];
                    $departmentShortName = $astaf['departmentShortName'];
                    $email = $astaf['email'];

                    if($username){
                        $user = User::getUserByUsername($username);
                        if($user){
                            $user->staff_number = $staff_number;
                            $user->save();
                        }else{
                            Log::info("MISSING IN PHONEBILL $username _ $staff_number _ $email");
                        }

                    }else{
                        Log::info("MISSING USERNAME $username _ $staff_number _ $email");
                    }


                }
                break;
            case 'disablestaff':
                $users = User::all();
                foreach($users as $user){
                    $userid = intval($user->id);
                    StaffPin::where('staff_key',$userid)->pluck();
                }

                break;
        }

    }

    public function getDepartmentIDByShortName($departmentShortName)
    {
        if(null == $departmentShortName){
            return 1;
        }

        switch ($departmentShortName) {
            case 'FIN':
                $departmentShortName = 'FINANCE';
                break;
            case 'CHP':
                $departmentShortName = 'CHAPLAINCY';
                break;
            case 'SUMC':
                $departmentShortName = 'CLINIC';
                break;
            case 'HK':
                $departmentShortName = 'HOUSEKEEPING';
                break;
            case 'REG':
                $departmentShortName = 'REGISTRAR';
                break;
            case 'REG':
                $departmentShortName = 'REGISTRAR';
                break;
            case 'PRC':
                $departmentShortName = 'PROCUREMENT';
                break;
            case 'SFAE':
                $departmentShortName = 'SIMS';
                break;
            case 'SEC':
                $departmentShortName = 'SECURITY';
                break;
            case 'SQA':
                $departmentShortName = 'STRATEGY';
                break;
        }

        $department = Department::getDepartmentByShortName(trim($departmentShortName));
        if($department){
            return $department->department_id;
        }else{
            return 1;
        }
    }
}
