<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Subsidiary;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CompetencyFrameworkSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. SUBSIDIARIES (Subsidiary Groups)
        // ============================================================
        $subsidiaries = [];

        $subsidiaries['LMI_LO'] = Subsidiary::firstOrCreate(
            ['code' => 'LMI_LO'],
            ['name' => 'LMI Logistics', 'is_main' => false]
        );
        $subsidiaries['LMI_DG'] = Subsidiary::firstOrCreate(
            ['code' => 'LMI_DG'],
            ['name' => 'LMI Digital', 'is_main' => false]
        );
        $subsidiaries['LMI_LA'] = Subsidiary::firstOrCreate(
            ['code' => 'LMI_LA'],
            ['name' => 'LMI Land Investments', 'is_main' => false]
        );
        $subsidiaries['LMI_SH'] = Subsidiary::firstOrCreate(
            ['code' => 'LMI_SH'],
            ['name' => 'LMI Shamrock', 'is_main' => false]
        );
        $subsidiaries['LMI_HO'] = Subsidiary::firstOrCreate(
            ['code' => 'LMI_HO'],
            ['name' => 'LMI Holdings Ltd', 'is_main' => false]
        );
        $subsidiaries['LMI_HM'] = Subsidiary::firstOrCreate(
            ['code' => 'LMI_HM'],
            ['name' => 'LMI Homes', 'is_main' => false]
        );
        $subsidiaries['LMI_UT'] = Subsidiary::firstOrCreate(
            ['code' => 'LMI_UT'],
            ['name' => 'LMI Utilities', 'is_main' => false]
        );

        // ============================================================
        // 2. COMPANIES
        // ============================================================
        $companies = [];

        $companies['TRANSVOLTA'] = Company::firstOrCreate(
            ['code' => 'TRANSVOLTA'],
            ['name' => 'Transvolta Network CompanyLtd', 'subsidiary_id' => $subsidiaries['LMI_LO']->id]
        );
        $companies['DIGITAL'] = Company::firstOrCreate(
            ['code' => 'DIGITAL'],
            ['name' => 'LMI Digital', 'subsidiary_id' => $subsidiaries['LMI_DG']->id]
        );
        $companies['OCT'] = Company::firstOrCreate(
            ['code' => 'OCT'],
            ['name' => 'Octoglow Ghana Ltd', 'subsidiary_id' => $subsidiaries['LMI_LA']->id]
        );
        $companies['IWC'] = Company::firstOrCreate(
            ['code' => 'IWC'],
            ['name' => 'International Warehousing Company', 'subsidiary_id' => $subsidiaries['LMI_LO']->id]
        );
        $companies['ATQC'] = Company::firstOrCreate(
            ['code' => 'ATQC'],
            ['name' => 'Atlantic Quarry and Concrete Products Ltd', 'subsidiary_id' => $subsidiaries['LMI_SH']->id]
        );
        $companies['LIMEX'] = Company::firstOrCreate(
            ['code' => 'LIMEX'],
            ['name' => 'LIMEX Ghana Ltd', 'subsidiary_id' => $subsidiaries['LMI_SH']->id]
        );
        $companies['DIC'] = Company::firstOrCreate(
            ['code' => 'DIC'],
            ['name' => 'Dawa Industrial City Limited', 'subsidiary_id' => $subsidiaries['LMI_LA']->id]
        );
        $companies['DFZE'] = Company::firstOrCreate(
            ['code' => 'DFZE'],
            ['name' => 'Dawa Free Zone Enclave Ltd', 'subsidiary_id' => $subsidiaries['LMI_LA']->id]
        );
        $companies['LMI'] = Company::firstOrCreate(
            ['code' => 'LMI'],
            ['name' => 'LMI Holdings Limited', 'subsidiary_id' => $subsidiaries['LMI_HO']->id]
        );
        $companies['LOG'] = Company::firstOrCreate(
            ['code' => 'LOG'],
            ['name' => 'LMI Logistics Ltd', 'subsidiary_id' => $subsidiaries['LMI_LO']->id]
        );
        $companies['LPP'] = Company::firstOrCreate(
            ['code' => 'LPP'],
            ['name' => 'LMI Plant Pool', 'subsidiary_id' => $subsidiaries['LMI_LO']->id]
        );
        $companies['MBE'] = Company::firstOrCreate(
            ['code' => 'MBE'],
            ['name' => 'McKenzie Brown Ghana Limited', 'subsidiary_id' => $subsidiaries['LMI_SH']->id]
        );
        $companies['PMH'] = Company::firstOrCreate(
            ['code' => 'PMH'],
            ['name' => 'Patrick Murphy Homes', 'subsidiary_id' => $subsidiaries['LMI_HM']->id]
        );
        $companies['LH'] = Company::firstOrCreate(
            ['code' => 'LH'],
            ['name' => 'LMI Homes', 'subsidiary_id' => $subsidiaries['LMI_HM']->id]
        );
        $companies['SFI'] = Company::firstOrCreate(
            ['code' => 'SFI'],
            ['name' => 'Solar For Industries', 'subsidiary_id' => $subsidiaries['LMI_UT']->id]
        );
        $companies['JMC'] = Company::firstOrCreate(
            ['code' => 'JMC'],
            ['name' => 'John Murphy Construction', 'subsidiary_id' => $subsidiaries['LMI_SH']->id]
        );
        $companies['DTL'] = Company::firstOrCreate(
            ['code' => 'DTL'],
            ['name' => 'Datacom Telecommunications Ltd', 'subsidiary_id' => $subsidiaries['LMI_DG']->id]
        );
        $companies['EPC'] = Company::firstOrCreate(
            ['code' => 'EPC'],
            ['name' => 'Enclave Power Company', 'subsidiary_id' => $subsidiaries['LMI_UT']->id]
        );
        $companies['UT'] = Company::firstOrCreate(
            ['code' => 'UT'],
            ['name' => 'LMI Utilities Ltd', 'subsidiary_id' => $subsidiaries['LMI_UT']->id]
        );
        $companies['HEL'] = Company::firstOrCreate(
            ['code' => 'HEL'],
            ['name' => 'Helios Solar Company Ltd', 'subsidiary_id' => $subsidiaries['LMI_UT']->id]
        );
        $companies['SW'] = Company::firstOrCreate(
            ['code' => 'SW'],
            ['name' => 'Southern Water Company Ltd', 'subsidiary_id' => $subsidiaries['LMI_UT']->id]
        );

        // ============================================================
        // 3. DEPARTMENTS
        // ============================================================
        $departments = [];

        $departments['P&F__TRANSVOLTA'] = Department::firstOrCreate(
            ['code' => 'P&F', 'company_id' => $companies['TRANSVOLTA']->id],
            ['name' => 'Projects & Facilities']
        );
        $departments['IT__DIGITAL'] = Department::firstOrCreate(
            ['code' => 'IT', 'company_id' => $companies['DIGITAL']->id],
            ['name' => 'Information Technology']
        );
        $departments['BD__DIGITAL'] = Department::firstOrCreate(
            ['code' => 'BD', 'company_id' => $companies['DIGITAL']->id],
            ['name' => 'Business development']
        );
        $departments['ADM__DIGITAL'] = Department::firstOrCreate(
            ['code' => 'ADM', 'company_id' => $companies['DIGITAL']->id],
            ['name' => 'Administration']
        );
        $departments['PM__OCT'] = Department::firstOrCreate(
            ['code' => 'PM', 'company_id' => $companies['OCT']->id],
            ['name' => 'Park Management']
        );
        $departments['WAR__IWC'] = Department::firstOrCreate(
            ['code' => 'WAR', 'company_id' => $companies['IWC']->id],
            ['name' => 'Warehousing']
        );
        $departments['FA__TRANSVOLTA'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['TRANSVOLTA']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['LOG__TRANSVOLTA'] = Department::firstOrCreate(
            ['code' => 'LOG', 'company_id' => $companies['TRANSVOLTA']->id],
            ['name' => 'Logistics']
        );
        $departments['PRD&O__ATQC'] = Department::firstOrCreate(
            ['code' => 'PRD&O', 'company_id' => $companies['ATQC']->id],
            ['name' => 'Production & Operations']
        );
        $departments['OPE__LIMEX'] = Department::firstOrCreate(
            ['code' => 'OPE', 'company_id' => $companies['LIMEX']->id],
            ['name' => 'Operations']
        );
        $departments['FA__DIGITAL'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['DIGITAL']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['ADM__DIC'] = Department::firstOrCreate(
            ['code' => 'ADM', 'company_id' => $companies['DIC']->id],
            ['name' => 'Administration']
        );
        $departments['LAD__DFZE'] = Department::firstOrCreate(
            ['code' => 'LAD', 'company_id' => $companies['DFZE']->id],
            ['name' => 'Land Acquisitions and Development']
        );
        $departments['INF__DFZE'] = Department::firstOrCreate(
            ['code' => 'INF', 'company_id' => $companies['DFZE']->id],
            ['name' => 'Infrastructure']
        );
        $departments['NB__DFZE'] = Department::firstOrCreate(
            ['code' => 'NB', 'company_id' => $companies['DFZE']->id],
            ['name' => 'New Business']
        );
        $departments['INF__DIC'] = Department::firstOrCreate(
            ['code' => 'INF', 'company_id' => $companies['DIC']->id],
            ['name' => 'Infrastructure']
        );
        $departments['PM__DIC'] = Department::firstOrCreate(
            ['code' => 'PM', 'company_id' => $companies['DIC']->id],
            ['name' => 'Park Management']
        );
        $departments['MC__DFZE'] = Department::firstOrCreate(
            ['code' => 'MC', 'company_id' => $companies['DFZE']->id],
            ['name' => 'Marketing Communications']
        );
        $departments['MC__DIC'] = Department::firstOrCreate(
            ['code' => 'MC', 'company_id' => $companies['DIC']->id],
            ['name' => 'Marketing Communications']
        );
        $departments['NB__DIC'] = Department::firstOrCreate(
            ['code' => 'NB', 'company_id' => $companies['DIC']->id],
            ['name' => 'New Business']
        );
        $departments['QS__DIC'] = Department::firstOrCreate(
            ['code' => 'QS', 'company_id' => $companies['DIC']->id],
            ['name' => 'Quantity surveying']
        );
        $departments['PM__DFZE'] = Department::firstOrCreate(
            ['code' => 'PM', 'company_id' => $companies['DFZE']->id],
            ['name' => 'Park Management']
        );
        $departments['FA__OCT'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['OCT']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['MC__OCT'] = Department::firstOrCreate(
            ['code' => 'MC', 'company_id' => $companies['OCT']->id],
            ['name' => 'Marketing Communications']
        );
        $departments['ADM__OCT'] = Department::firstOrCreate(
            ['code' => 'ADM', 'company_id' => $companies['OCT']->id],
            ['name' => 'Administration']
        );
        $departments['LEG__OCT'] = Department::firstOrCreate(
            ['code' => 'LEG', 'company_id' => $companies['OCT']->id],
            ['name' => 'Legal']
        );
        $departments['GM__OCT'] = Department::firstOrCreate(
            ['code' => 'GM', 'company_id' => $companies['OCT']->id],
            ['name' => 'General Management']
        );
        $departments['HR__OCT'] = Department::firstOrCreate(
            ['code' => 'HR', 'company_id' => $companies['OCT']->id],
            ['name' => 'Human Resources']
        );
        $departments['GM__LMI'] = Department::firstOrCreate(
            ['code' => 'GM', 'company_id' => $companies['LMI']->id],
            ['name' => 'General Management']
        );
        $departments['TRE__LMI'] = Department::firstOrCreate(
            ['code' => 'TRE', 'company_id' => $companies['LMI']->id],
            ['name' => 'Treasury']
        );
        $departments['FA__LMI'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['LMI']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['ADM__LMI'] = Department::firstOrCreate(
            ['code' => 'ADM', 'company_id' => $companies['LMI']->id],
            ['name' => 'Administration']
        );
        $departments['IA__LMI'] = Department::firstOrCreate(
            ['code' => 'IA', 'company_id' => $companies['LMI']->id],
            ['name' => 'Internal Audit']
        );
        $departments['HR__LMI'] = Department::firstOrCreate(
            ['code' => 'HR', 'company_id' => $companies['LMI']->id],
            ['name' => 'Human Resources']
        );
        $departments['PRO__LMI'] = Department::firstOrCreate(
            ['code' => 'PRO', 'company_id' => $companies['LMI']->id],
            ['name' => 'Procurement']
        );
        $departments['LOG__LOG'] = Department::firstOrCreate(
            ['code' => 'LOG', 'company_id' => $companies['LOG']->id],
            ['name' => 'Logistics']
        );
        $departments['GM__IWC'] = Department::firstOrCreate(
            ['code' => 'GM', 'company_id' => $companies['IWC']->id],
            ['name' => 'General Management']
        );
        $departments['SM__IWC'] = Department::firstOrCreate(
            ['code' => 'SM', 'company_id' => $companies['IWC']->id],
            ['name' => 'Sales & Marketing']
        );
        $departments['P&F__IWC'] = Department::firstOrCreate(
            ['code' => 'P&F', 'company_id' => $companies['IWC']->id],
            ['name' => 'Projects & Facilities']
        );
        $departments['FA__IWC'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['IWC']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['HS__IWC'] = Department::firstOrCreate(
            ['code' => 'HS', 'company_id' => $companies['IWC']->id],
            ['name' => 'Health and Safety']
        );
        $departments['FLO__LPP'] = Department::firstOrCreate(
            ['code' => 'FLO', 'company_id' => $companies['LPP']->id],
            ['name' => 'Fleet Operations']
        );
        $departments['FA__LPP'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['LPP']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['PRO__LPP'] = Department::firstOrCreate(
            ['code' => 'PRO', 'company_id' => $companies['LPP']->id],
            ['name' => 'Procurement']
        );
        $departments['GM__LPP'] = Department::firstOrCreate(
            ['code' => 'GM', 'company_id' => $companies['LPP']->id],
            ['name' => 'General Management']
        );
        $departments['PRD__MBE'] = Department::firstOrCreate(
            ['code' => 'PRD', 'company_id' => $companies['MBE']->id],
            ['name' => 'Production']
        );
        $departments['MNT__MBE'] = Department::firstOrCreate(
            ['code' => 'MNT', 'company_id' => $companies['MBE']->id],
            ['name' => 'Maintenance']
        );
        $departments['FA__MBE'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['MBE']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['HR__MBE'] = Department::firstOrCreate(
            ['code' => 'HR', 'company_id' => $companies['MBE']->id],
            ['name' => 'Human Resources']
        );
        $departments['HS__MBE'] = Department::firstOrCreate(
            ['code' => 'HS', 'company_id' => $companies['MBE']->id],
            ['name' => 'Health and Safety']
        );
        $departments['PRO__MBE'] = Department::firstOrCreate(
            ['code' => 'PRO', 'company_id' => $companies['MBE']->id],
            ['name' => 'Procurement']
        );
        $departments['PRD&O__MBE'] = Department::firstOrCreate(
            ['code' => 'PRD&O', 'company_id' => $companies['MBE']->id],
            ['name' => 'Production & Operations']
        );
        $departments['GM__MBE'] = Department::firstOrCreate(
            ['code' => 'GM', 'company_id' => $companies['MBE']->id],
            ['name' => 'General Management']
        );
        $departments['OPE__PMH'] = Department::firstOrCreate(
            ['code' => 'OPE', 'company_id' => $companies['PMH']->id],
            ['name' => 'Operations']
        );
        $departments['GM__LH'] = Department::firstOrCreate(
            ['code' => 'GM', 'company_id' => $companies['LH']->id],
            ['name' => 'General Management']
        );
        $departments['FA__LH'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['LH']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['OPE__LH'] = Department::firstOrCreate(
            ['code' => 'OPE', 'company_id' => $companies['LH']->id],
            ['name' => 'Operations']
        );
        $departments['SUR__LH'] = Department::firstOrCreate(
            ['code' => 'SUR', 'company_id' => $companies['LH']->id],
            ['name' => 'Survey']
        );
        $departments['ADM__LH'] = Department::firstOrCreate(
            ['code' => 'ADM', 'company_id' => $companies['LH']->id],
            ['name' => 'Administration']
        );
        $departments['EO__SFI'] = Department::firstOrCreate(
            ['code' => 'EO', 'company_id' => $companies['SFI']->id],
            ['name' => 'Engineering and Operations']
        );
        $departments['HS__SFI'] = Department::firstOrCreate(
            ['code' => 'HS', 'company_id' => $companies['SFI']->id],
            ['name' => 'Health and Safety']
        );
        $departments['ADM__ATQC'] = Department::firstOrCreate(
            ['code' => 'ADM', 'company_id' => $companies['ATQC']->id],
            ['name' => 'Administration']
        );
        $departments['FA__ATQC'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['ATQC']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['GM__ATQC'] = Department::firstOrCreate(
            ['code' => 'GM', 'company_id' => $companies['ATQC']->id],
            ['name' => 'General Management']
        );
        $departments['HR__ATQC'] = Department::firstOrCreate(
            ['code' => 'HR', 'company_id' => $companies['ATQC']->id],
            ['name' => 'Human Resources']
        );
        $departments['BD__ATQC'] = Department::firstOrCreate(
            ['code' => 'BD', 'company_id' => $companies['ATQC']->id],
            ['name' => 'Business development']
        );
        $departments['PRO__ATQC'] = Department::firstOrCreate(
            ['code' => 'PRO', 'company_id' => $companies['ATQC']->id],
            ['name' => 'Procurement']
        );
        $departments['SUR__JMC'] = Department::firstOrCreate(
            ['code' => 'SUR', 'company_id' => $companies['JMC']->id],
            ['name' => 'Survey']
        );
        $departments['P&O__JMC'] = Department::firstOrCreate(
            ['code' => 'P&O', 'company_id' => $companies['JMC']->id],
            ['name' => 'Projects & Operations']
        );
        $departments['FA__JMC'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['JMC']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['HR__JMC'] = Department::firstOrCreate(
            ['code' => 'HR', 'company_id' => $companies['JMC']->id],
            ['name' => 'Human Resources']
        );
        $departments['ADM__JMC'] = Department::firstOrCreate(
            ['code' => 'ADM', 'company_id' => $companies['JMC']->id],
            ['name' => 'Administration']
        );
        $departments['QS__JMC'] = Department::firstOrCreate(
            ['code' => 'QS', 'company_id' => $companies['JMC']->id],
            ['name' => 'Quantity surveying']
        );
        $departments['PRO__JMC'] = Department::firstOrCreate(
            ['code' => 'PRO', 'company_id' => $companies['JMC']->id],
            ['name' => 'Procurement']
        );
        $departments['FA__DTL'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['DTL']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['EO__DTL'] = Department::firstOrCreate(
            ['code' => 'EO', 'company_id' => $companies['DTL']->id],
            ['name' => 'Engineering and Operations']
        );
        $departments['EO__EPC'] = Department::firstOrCreate(
            ['code' => 'EO', 'company_id' => $companies['EPC']->id],
            ['name' => 'Engineering and Operations']
        );
        $departments['FA__EPC'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['EPC']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['GM__UT'] = Department::firstOrCreate(
            ['code' => 'GM', 'company_id' => $companies['UT']->id],
            ['name' => 'General Management']
        );
        $departments['EO__UT'] = Department::firstOrCreate(
            ['code' => 'EO', 'company_id' => $companies['UT']->id],
            ['name' => 'Engineering and Operations']
        );
        $departments['HS__UT'] = Department::firstOrCreate(
            ['code' => 'HS', 'company_id' => $companies['UT']->id],
            ['name' => 'Health and Safety']
        );
        $departments['ADM__UT'] = Department::firstOrCreate(
            ['code' => 'ADM', 'company_id' => $companies['UT']->id],
            ['name' => 'Administration']
        );
        $departments['MO__UT'] = Department::firstOrCreate(
            ['code' => 'MO', 'company_id' => $companies['UT']->id],
            ['name' => 'Market Operations']
        );
        $departments['CSER__UT'] = Department::firstOrCreate(
            ['code' => 'CSER', 'company_id' => $companies['UT']->id],
            ['name' => 'Customer and External Relations']
        );
        $departments['FA__UT'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['UT']->id],
            ['name' => 'Finance and Accounts']
        );
        $departments['HR__UT'] = Department::firstOrCreate(
            ['code' => 'HR', 'company_id' => $companies['UT']->id],
            ['name' => 'Human Resources']
        );
        $departments['EO__HEL'] = Department::firstOrCreate(
            ['code' => 'EO', 'company_id' => $companies['HEL']->id],
            ['name' => 'Engineering and Operations']
        );
        $departments['EO__SW'] = Department::firstOrCreate(
            ['code' => 'EO', 'company_id' => $companies['SW']->id],
            ['name' => 'Engineering and Operations']
        );
        $departments['FA__SW'] = Department::firstOrCreate(
            ['code' => 'FA', 'company_id' => $companies['SW']->id],
            ['name' => 'Finance and Accounts']
        );

        // ============================================================
        // 4. USERS & EMPLOYEES (Pass 1: create without manager_id)
        // ============================================================
        $usersByCode = [];   // employee_code => User
        $employeesByCode = []; // employee_code => Employee

        // Mr Samuel Yeboah Ofori
        $usersByCode['LLW005'] = User::firstOrCreate(
            ['email' => 's.ofori@lmi-logistics.com'],
            [
                'name'     => 'Samuel Yeboah Ofori',
                'password' => Hash::make('0241793173'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW005'] = Employee::firstOrCreate(
            ['employee_id' => '__LLW005'],
            [
                'first_name'        => 'Samuel',
                'last_name'         => 'Yeboah Ofori',
                'email'             => 's.ofori@lmi-logistics.com',
                'phone'             => '0241793173',
                'date_of_birth'     => '1991-02-19',
                'hire_date'         => '2019-09-02',
                'employment_status' => 'active',
                'job_title'         => 'PFM',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LLW005']->id,
                'department_id'     => $departments['P&F__TRANSVOLTA']->id,
                'company_id'        => $companies['TRANSVOLTA']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Anthony Kwame Counselor
        $usersByCode['LD004'] = User::firstOrCreate(
            ['email' => 'a.counselor@lmi-digitalgh.com'],
            [
                'name'     => 'Anthony Kwame Counselor',
                'password' => Hash::make('0244109962'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LD004'] = Employee::firstOrCreate(
            ['employee_id' => '_LD004'],
            [
                'first_name'        => 'Anthony',
                'last_name'         => 'Kwame Counselor',
                'email'             => 'a.counselor@lmi-digitalgh.com',
                'phone'             => '0244109962',
                'date_of_birth'     => '1984-01-08',
                'hire_date'         => '2025-06-23',
                'employment_status' => 'active',
                'job_title'         => 'ITM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LD004']->id,
                'department_id'     => $departments['IT__DIGITAL']->id,
                'company_id'        => $companies['DIGITAL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr Kwabena Asante
        $usersByCode['LD005'] = User::firstOrCreate(
            ['email' => 'k.asante@lmi-digitalgh.com'],
            [
                'name'     => 'Kwabena Asante',
                'password' => Hash::make('0277791862'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LD005'] = Employee::firstOrCreate(
            ['employee_id' => '_LD005'],
            [
                'first_name'        => 'Kwabena',
                'last_name'         => 'Asante',
                'email'             => 'k.asante@lmi-digitalgh.com',
                'phone'             => '0277791862',
                'date_of_birth'     => '1989-01-10',
                'hire_date'         => '2025-06-26',
                'employment_status' => 'active',
                'job_title'         => 'BDM',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['LD005']->id,
                'department_id'     => $departments['BD__DIGITAL']->id,
                'company_id'        => $companies['DIGITAL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr Nicholas Emmanuel Arthur
        $usersByCode['LD006'] = User::firstOrCreate(
            ['email' => 'nearlhur24@gmail.com'],
            [
                'name'     => 'Nicholas Emmanuel Arthur',
                'password' => Hash::make('0244164262'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LD006'] = Employee::firstOrCreate(
            ['employee_id' => '_LD006'],
            [
                'first_name'        => 'Nicholas',
                'last_name'         => 'Emmanuel Arthur',
                'email'             => 'nearlhur24@gmail.com',
                'phone'             => '0244164262',
                'date_of_birth'     => '1984-07-11',
                'hire_date'         => '2025-08-04',
                'employment_status' => 'active',
                'job_title'         => 'PDRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LD006']->id,
                'department_id'     => $departments['ADM__DIGITAL']->id,
                'company_id'        => $companies['DIGITAL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr Ezekiel Anim Obuobisa
        $usersByCode['LD008'] = User::firstOrCreate(
            ['email' => 'e.anim@lmi-digitalgh.com'],
            [
                'name'     => 'Ezekiel Anim Obuobisa',
                'password' => Hash::make('0544764336'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LD008'] = Employee::firstOrCreate(
            ['employee_id' => '_LD008'],
            [
                'first_name'        => 'Ezekiel',
                'last_name'         => 'Anim Obuobisa',
                'email'             => 'e.anim@lmi-digitalgh.com',
                'phone'             => '0544764336',
                'date_of_birth'     => '2002-04-15',
                'hire_date'         => '2025-10-06',
                'employment_status' => 'active',
                'job_title'         => 'S&ASO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LD008']->id,
                'department_id'     => $departments['IT__DIGITAL']->id,
                'company_id'        => $companies['DIGITAL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr Jackson Agbenyawu
        $usersByCode['LHI001'] = User::firstOrCreate(
            ['email' => 'j.agbenyawu@lmi-landinvestments.com'],
            [
                'name'     => 'Jackson Agbenyawu',
                'password' => Hash::make('0249630252'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI001'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI001'],
            [
                'first_name'        => 'Jackson',
                'last_name'         => 'Agbenyawu',
                'email'             => 'j.agbenyawu@lmi-landinvestments.com',
                'phone'             => '0249630252',
                'date_of_birth'     => '1983-03-07',
                'hire_date'         => '2018-02-01',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI001']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Prosper Agboba
        $usersByCode['LHI002'] = User::firstOrCreate(
            ['email' => 'p.agboba@lmi-landinvestments.com'],
            [
                'name'     => 'Prosper Agboba',
                'password' => Hash::make('0543143529'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI002'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI002'],
            [
                'first_name'        => 'Prosper',
                'last_name'         => 'Agboba',
                'email'             => 'p.agboba@lmi-landinvestments.com',
                'phone'             => '0543143529',
                'date_of_birth'     => '1981-07-04',
                'hire_date'         => '2018-02-01',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI002']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Martin Ayilingya
        $usersByCode['LHI004'] = User::firstOrCreate(
            ['email' => 'm.ayilingya@lmi-landinvestments.com'],
            [
                'name'     => 'Martin Ayilingya',
                'password' => Hash::make('0540781152'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI004'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI004'],
            [
                'first_name'        => 'Martin',
                'last_name'         => 'Ayilingya',
                'email'             => 'm.ayilingya@lmi-landinvestments.com',
                'phone'             => '0540781152',
                'date_of_birth'     => '1982-11-09',
                'hire_date'         => '2018-03-26',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI004']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Kudjo Amenyo
        $usersByCode['LHI005'] = User::firstOrCreate(
            ['email' => 'k.amenyo@lmi-landinvestments.com'],
            [
                'name'     => 'Kudjo Amenyo',
                'password' => Hash::make('0247589136'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI005'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI005'],
            [
                'first_name'        => 'Kudjo',
                'last_name'         => 'Amenyo',
                'email'             => 'k.amenyo@lmi-landinvestments.com',
                'phone'             => '0247589136',
                'date_of_birth'     => '1986-03-03',
                'hire_date'         => '2018-04-04',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI005']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Daniel Klutse
        $usersByCode['LHI006'] = User::firstOrCreate(
            ['email' => 'd.klutse@lmi-landinvestments.com'],
            [
                'name'     => 'Daniel Klutse',
                'password' => Hash::make('0556378945'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI006'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI006'],
            [
                'first_name'        => 'Daniel',
                'last_name'         => 'Klutse',
                'email'             => 'd.klutse@lmi-landinvestments.com',
                'phone'             => '0556378945',
                'date_of_birth'     => '1992-10-03',
                'hire_date'         => '2018-05-15',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI006']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Ebenezer Nartey
        $usersByCode['LHI007'] = User::firstOrCreate(
            ['email' => 'e.nartey@lmi-landinvestments.com'],
            [
                'name'     => 'Ebenezer Nartey',
                'password' => Hash::make('0548192042'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI007'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI007'],
            [
                'first_name'        => 'Ebenezer',
                'last_name'         => 'Nartey',
                'email'             => 'e.nartey@lmi-landinvestments.com',
                'phone'             => '0548192042',
                'date_of_birth'     => '1988-12-12',
                'hire_date'         => '2018-05-28',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI007']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Godwin Asilevi
        $usersByCode['LHI009'] = User::firstOrCreate(
            ['email' => 'g.asilevi@lmi-landinvestments.com'],
            [
                'name'     => 'Godwin Asilevi',
                'password' => Hash::make('0543424060'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI009'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI009'],
            [
                'first_name'        => 'Godwin',
                'last_name'         => 'Asilevi',
                'email'             => 'g.asilevi@lmi-landinvestments.com',
                'phone'             => '0543424060',
                'date_of_birth'     => '1983-08-14',
                'hire_date'         => '2018-07-22',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI009']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mrs Saudatu Shaibu
        $usersByCode['LHI012'] = User::firstOrCreate(
            ['email' => 's.shaibu@lmi-landinvestments.com'],
            [
                'name'     => 'Saudatu Shaibu',
                'password' => Hash::make('0246469287'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI012'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI012'],
            [
                'first_name'        => 'Saudatu',
                'last_name'         => 'Shaibu',
                'email'             => 's.shaibu@lmi-landinvestments.com',
                'phone'             => '0246469287',
                'date_of_birth'     => '1979-05-25',
                'hire_date'         => '2020-05-20',
                'employment_status' => 'active',
                'job_title'         => 'SG',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI012']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Gideon Nyakpo
        $usersByCode['LHI014'] = User::firstOrCreate(
            ['email' => 'g.nyakpo@lmi-landinvestments.com'],
            [
                'name'     => 'Gideon Nyakpo',
                'password' => Hash::make('0246856854'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI014'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI014'],
            [
                'first_name'        => 'Gideon',
                'last_name'         => 'Nyakpo',
                'email'             => 'g.nyakpo@lmi-landinvestments.com',
                'phone'             => '0246856854',
                'date_of_birth'     => '1991-07-31',
                'hire_date'         => '2021-04-12',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI014']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Alexander Boakye
        $usersByCode['LHI019'] = User::firstOrCreate(
            ['email' => 'lhi019@lmi-group.local'],
            [
                'name'     => 'Alexander Boakye',
                'password' => Hash::make('0248852160'), 
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI019'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI019'],
            [
                'first_name'        => 'Alexander',
                'last_name'         => 'Boakye',
                'email'             => 'lhi019@lmi-group.local',
                'phone'             => '0248852160',
                'date_of_birth'     => '1991-07-31',
                'hire_date'         => '2022-06-16',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI019']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Richard Konlan
        $usersByCode['LHI020'] = User::firstOrCreate(
            ['email' => 'lhi020@lmi-group.local'],
            [
                'name'     => 'Richard Konlan',
                'password' => Hash::make('0249024960'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI020'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI020'],
            [
                'first_name'        => 'Richard',
                'last_name'         => 'Konlan',
                'email'             => 'lhi020@lmi-group.local',
                'phone'             => '0249024960',
                'date_of_birth'     => '1991-07-31',
                'hire_date'         => '2022-05-10',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI020']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Michael Adu-Brimpong
        $usersByCode['LHI022'] = User::firstOrCreate(
            ['email' => 'lhi022@lmi-group.local'],
            [
                'name'     => 'Michael Adu-Brimpong',
                'password' => Hash::make('0554486045'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI022'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI022'],
            [
                'first_name'        => 'Michael',
                'last_name'         => 'Adu-Brimpong',
                'email'             => 'lhi022@lmi-group.local',
                'phone'             => '0554486045',
                'date_of_birth'     => '1999-05-15',
                'hire_date'         => '2023-09-16',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI022']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Augustine Hammond
        $usersByCode['LHI025'] = User::firstOrCreate(
            ['email' => 'lhi025@lmi-group.local'],
            [
                'name'     => 'Augustine Hammond',
                'password' => Hash::make('0570749057'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI025'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI025'],
            [
                'first_name'        => 'Augustine',
                'last_name'         => 'Hammond',
                'email'             => 'lhi025@lmi-group.local',
                'phone'             => '0570749057',
                'date_of_birth'     => '1995-11-28',
                'hire_date'         => '2024-02-08',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI025']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Prince Nartey Addo
        $usersByCode['LHI029'] = User::firstOrCreate(
            ['email' => 'lhi029@lmi-group.local'],
            [
                'name'     => 'Prince Nartey Addo',
                'password' => Hash::make('0257119768'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI029'] = Employee::firstOrCreate(
            ['employee_id' => '_LHI029'],
            [
                'first_name'        => 'Prince',
                'last_name'         => 'Nartey Addo',
                'email'             => 'lhi029@lmi-group.local',
                'phone'             => '0257119768',
                'date_of_birth'     => '2002-05-21',
                'hire_date'         => '2025-05-26',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI029']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr John Andoh
        $usersByCode['LHQ004'] = User::firstOrCreate(
            ['email' => 'jo.andoh@lmi-ghana.com'],
            [
                'name'     => 'John Andoh',
                'password' => Hash::make('0547254874'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ004'] = Employee::firstOrCreate(
            ['employee_id' => '_LHQ004'],
            [
                'first_name'        => 'John',
                'last_name'         => 'Andoh',
                'email'             => 'jo.andoh@lmi-ghana.com',
                'phone'             => '0547254874',
                'date_of_birth'     => '1965-03-06',
                'hire_date'         => '2010-02-21',
                'employment_status' => 'active',
                'job_title'         => 'SG',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHQ004']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Abubakar Somaila
        $usersByCode['LHQ005'] = User::firstOrCreate(
            ['email' => 'a.somaila@lmi-ghana.com'],
            [
                'name'     => 'Abubakar Somaila',
                'password' => Hash::make('0209689831'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ005'] = Employee::firstOrCreate(
            ['employee_id' => '_LHQ005'],
            [
                'first_name'        => 'Abubakar',
                'last_name'         => 'Somaila',
                'email'             => 'a.somaila@lmi-ghana.com',
                'phone'             => '0209689831',
                'date_of_birth'     => '1969-02-05',
                'hire_date'         => '2010-04-01',
                'employment_status' => 'active',
                'job_title'         => 'SG',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHQ005']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Baba Ali
        $usersByCode['LHQ006'] = User::firstOrCreate(
            ['email' => 'b.ali@lmi-ghana.com'],
            [
                'name'     => 'Baba Ali',
                'password' => Hash::make('0203897417'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ006'] = Employee::firstOrCreate(
            ['employee_id' => '_LHQ006'],
            [
                'first_name'        => 'Baba',
                'last_name'         => 'Ali',
                'email'             => 'b.ali@lmi-ghana.com',
                'phone'             => '0203897417',
                'date_of_birth'     => '1966-05-07',
                'hire_date'         => '2010-05-19',
                'employment_status' => 'active',
                'job_title'         => 'SG',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHQ006']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Gabriel Arthur
        $usersByCode['LHQ009'] = User::firstOrCreate(
            ['email' => 'g.arthur@lmi-ghana.com'],
            [
                'name'     => 'Gabriel Arthur',
                'password' => Hash::make('0508336595'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ009'] = Employee::firstOrCreate(
            ['employee_id' => '_LHQ009'],
            [
                'first_name'        => 'Gabriel',
                'last_name'         => 'Arthur',
                'email'             => 'g.arthur@lmi-ghana.com',
                'phone'             => '0508336595',
                'date_of_birth'     => '1969-08-05',
                'hire_date'         => '2014-03-20',
                'employment_status' => 'active',
                'job_title'         => 'SG',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHQ009']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Eric Andoh
        $usersByCode['LLW024'] = User::firstOrCreate(
            ['email' => 'llw024@lmi-group.local'],
            [
                'name'     => 'Eric Andoh',
                'password' => Hash::make('0541442179'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW024'] = Employee::firstOrCreate(
            ['employee_id' => '_LLW024'],
            [
                'first_name'        => 'Eric',
                'last_name'         => 'Andoh',
                'email'             => 'llw024@lmi-group.local',
                'phone'             => '0541442179',
                'date_of_birth'     => '1981-03-03',
                'hire_date'         => '2021-11-01',
                'employment_status' => 'active',
                'job_title'         => 'MLO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LLW024']->id,
                'department_id'     => $departments['WAR__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Charles Darkwah
        $usersByCode['LLW028'] = User::firstOrCreate(
            ['email' => 'c.darkwah@lmi-logistics.com'],
            [
                'name'     => 'Charles Darkwah',
                'password' => Hash::make('0540450545'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW028'] = Employee::firstOrCreate(
            ['employee_id' => '_LLW028'],
            [
                'first_name'        => 'Charles',
                'last_name'         => 'Darkwah',
                'email'             => 'c.darkwah@lmi-logistics.com',
                'phone'             => '0540450545',
                'date_of_birth'     => '1996-01-15',
                'hire_date'         => '2023-11-01',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLW028']->id,
                'department_id'     => $departments['FA__TRANSVOLTA']->id,
                'company_id'        => $companies['TRANSVOLTA']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Duke Sackitey Nyako
        $usersByCode['LLW033'] = User::firstOrCreate(
            ['email' => 'd.sackitey@lmi-logistics.com'],
            [
                'name'     => 'Duke Sackitey Nyako',
                'password' => Hash::make('0595966210'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW033'] = Employee::firstOrCreate(
            ['employee_id' => '_LLW033'],
            [
                'first_name'        => 'Duke',
                'last_name'         => 'Sackitey Nyako',
                'email'             => 'd.sackitey@lmi-logistics.com',
                'phone'             => '0595966210',
                'date_of_birth'     => '1999-01-11',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'FPT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLW033']->id,
                'department_id'     => $departments['P&F__TRANSVOLTA']->id,
                'company_id'        => $companies['TRANSVOLTA']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Samuel Yeboah Ofori..
        $usersByCode['LLW038'] = User::firstOrCreate(
            ['email' => 'llw038@lmi-group.local'],
            [
                'name'     => 'Samuel Yeboah Ofori',
                'password' => Hash::make('0244642944'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW038'] = Employee::firstOrCreate(
            ['employee_id' => '_LLW038'],
            [
                'first_name'        => 'Samuel',
                'last_name'         => 'Yeboah Ofori',
                'email'             => 'llw038@lmi-group.local',
                'phone'             => '0244642944',
                'date_of_birth'     => '1976-09-06',
                'hire_date'         => '2025-04-02',
                'employment_status' => 'active',
                'job_title'         => 'PDRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LLW038']->id,
                'department_id'     => $departments['LOG__TRANSVOLTA']->id,
                'company_id'        => $companies['TRANSVOLTA']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Solomon Ofori
        $usersByCode['SHC050'] = User::firstOrCreate(
            ['email' => 'shc050@lmi-group.local'],
            [
                'name'     => 'Solomon Ofori',
                'password' => Hash::make('0594638388'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC050'] = Employee::firstOrCreate(
            ['employee_id' => '_SHC050'],
            [
                'first_name'        => 'Solomon',
                'last_name'         => 'Ofori',
                'email'             => 'shc050@lmi-group.local',
                'phone'             => '0594638388',
                'date_of_birth'     => '2001-11-03',
                'hire_date'         => '2023-01-25',
                'employment_status' => 'active',
                'job_title'         => 'TPO',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SHC050']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Peter Asamoah
        $usersByCode['SHL001'] = User::firstOrCreate(
            ['email' => 'shl001@lmi-group.local'],
            [
                'name'     => 'Peter Asamoah',
                'password' => Hash::make('0246761361'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHL001'] = Employee::firstOrCreate(
            ['employee_id' => '_SHL001'],
            [
                'first_name'        => 'Peter',
                'last_name'         => 'Asamoah',
                'email'             => 'shl001@lmi-group.local',
                'phone'             => '0246761361',
                'date_of_birth'     => '1963-04-10',
                'hire_date'         => '2017-02-08',
                'employment_status' => 'active',
                'job_title'         => 'CPS',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SHL001']->id,
                'department_id'     => $departments['OPE__LIMEX']->id,
                'company_id'        => $companies['LIMEX']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Kon Anafo
        $usersByCode['SHL003'] = User::firstOrCreate(
            ['email' => 'shl003@lmi-group.local'],
            [
                'name'     => 'Kon Anafo',
                'password' => Hash::make('0541523626'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHL003'] = Employee::firstOrCreate(
            ['employee_id' => '_SHL003'],
            [
                'first_name'        => 'Kon',
                'last_name'         => 'Anafo',
                'email'             => 'shl003@lmi-group.local',
                'phone'             => '0541523626',
                'date_of_birth'     => '1950-07-15',
                'hire_date'         => '2001-01-01',
                'employment_status' => 'active',
                'job_title'         => 'QRRYS',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SHL003']->id,
                'department_id'     => $departments['OPE__LIMEX']->id,
                'company_id'        => $companies['LIMEX']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Issaka Yakubu
        $usersByCode['SHL004'] = User::firstOrCreate(
            ['email' => 'shl004@lmi-group.local'],
            [
                'name'     => 'Issaka Yakubu',
                'password' => Hash::make('0275047419'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHL004'] = Employee::firstOrCreate(
            ['employee_id' => '_SHL004'],
            [
                'first_name'        => 'Issaka',
                'last_name'         => 'Yakubu',
                'email'             => 'shl004@lmi-group.local',
                'phone'             => '0275047419',
                'date_of_birth'     => '1947-04-10',
                'hire_date'         => '2001-01-01',
                'employment_status' => 'active',
                'job_title'         => 'CPS',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SHL004']->id,
                'department_id'     => $departments['OPE__LIMEX']->id,
                'company_id'        => $companies['LIMEX']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Ms Jessica Kesewaa Amponsah
        $usersByCode['LD003'] = User::firstOrCreate(
            ['email' => 'j.amponsah@lmi-digitalgh.com'],
            [
                'name'     => 'Jessica Kesewaa Amponsah',
                'password' => Hash::make('0200646825'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LD003'] = Employee::firstOrCreate(
            ['employee_id' => 'LD003'],
            [
                'first_name'        => 'Jessica',
                'last_name'         => 'Kesewaa Amponsah',
                'email'             => 'j.amponsah@lmi-digitalgh.com',
                'phone'             => '0200646825',
                'date_of_birth'     => '1991-11-24',
                'hire_date'         => '2025-05-12',
                'employment_status' => 'active',
                'job_title'         => 'BCSO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LD003']->id,
                'department_id'     => $departments['FA__DIGITAL']->id,
                'company_id'        => $companies['DIGITAL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr Edward Yaw Greey
        $usersByCode['LHD002'] = User::firstOrCreate(
            ['email' => 'e.greey@lmi-landinvestments.com'],
            [
                'name'     => 'Edward Yaw Greey',
                'password' => Hash::make('0244038541'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD002'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD002'],
            [
                'first_name'        => 'Edward',
                'last_name'         => 'Yaw Greey',
                'email'             => 'e.greey@lmi-landinvestments.com',
                'phone'             => '0244038541',
                'date_of_birth'     => '1979-01-18',
                'hire_date'         => '2021-06-01',
                'employment_status' => 'active',
                'job_title'         => 'PDRV',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LHD002']->id,
                'department_id'     => $departments['ADM__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Francis Adjei
        $usersByCode['LHD004'] = User::firstOrCreate(
            ['email' => 'f.adjei@lmi-landinvestments.com'],
            [
                'name'     => 'Francis Adjei',
                'password' => Hash::make('0245225652'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD004'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD004'],
            [
                'first_name'        => 'Francis',
                'last_name'         => 'Adjei',
                'email'             => 'f.adjei@lmi-landinvestments.com',
                'phone'             => '0245225652',
                'date_of_birth'     => '1993-05-19',
                'hire_date'         => '2021-09-10',
                'employment_status' => 'active',
                'job_title'         => 'PDRV',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LHD004']->id,
                'department_id'     => $departments['ADM__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Richmond Armah
        $usersByCode['LHD005'] = User::firstOrCreate(
            ['email' => 'r.armah@lmi-landinvestments.com'],
            [
                'name'     => 'Richmond Armah',
                'password' => Hash::make('0550574481'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD005'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD005'],
            [
                'first_name'        => 'Richmond',
                'last_name'         => 'Armah',
                'email'             => 'r.armah@lmi-landinvestments.com',
                'phone'             => '0550574481',
                'date_of_birth'     => '1982-06-21',
                'hire_date'         => '2021-11-01',
                'employment_status' => 'active',
                'job_title'         => 'LAM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LHD005']->id,
                'department_id'     => $departments['LAD__DFZE']->id,
                'company_id'        => $companies['DFZE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Ebenezer Ansong Offei
        $usersByCode['LHD009'] = User::firstOrCreate(
            ['email' => 'e.offei@lmi-landinvestments.com'],
            [
                'name'     => 'Ebenezer Ansong Offei',
                'password' => Hash::make('0246934144'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD009'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD009'],
            [
                'first_name'        => 'Ebenezer',
                'last_name'         => 'Ansong Offei',
                'email'             => 'e.offei@lmi-landinvestments.com',
                'phone'             => '0246934144',
                'date_of_birth'     => '1982-12-26',
                'hire_date'         => '2022-05-04',
                'employment_status' => 'active',
                'job_title'         => 'PJCTC',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['LHD009']->id,
                'department_id'     => $departments['INF__DFZE']->id,
                'company_id'        => $companies['DFZE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Ekow Eyeson Ghansah
        $usersByCode['LHD010'] = User::firstOrCreate(
            ['email' => 'e.eyeson-ghansah@lmi-landinvestments.com'],
            [
                'name'     => 'Ekow Eyeson Ghansah',
                'password' => Hash::make('0265857233 / 0559699006'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD010'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD010'],
            [
                'first_name'        => 'Ekow',
                'last_name'         => 'Eyeson Ghansah',
                'email'             => 'e.eyeson-ghansah@lmi-landinvestments.com',
                'phone'             => '0265857233 / 0559699006',
                'date_of_birth'     => '1976-10-21',
                'hire_date'         => '2022-06-15',
                'employment_status' => 'active',
                'job_title'         => 'NBM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LHD010']->id,
                'department_id'     => $departments['NB__DFZE']->id,
                'company_id'        => $companies['DFZE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Alaric Nii Adjetey Okoe
        $usersByCode['LHD012'] = User::firstOrCreate(
            ['email' => 'a.okoe@lmi-landinvestments.com'],
            [
                'name'     => 'Alaric Nii Adjetey Okoe',
                'password' => Hash::make('0207228342'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD012'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD012'],
            [
                'first_name'        => 'Alaric',
                'last_name'         => 'Nii Adjetey Okoe',
                'email'             => 'a.okoe@lmi-landinvestments.com',
                'phone'             => '0207228342',
                'date_of_birth'     => '1989-03-18',
                'hire_date'         => '2023-08-01',
                'employment_status' => 'active',
                'job_title'         => 'SSUPVR',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LHD012']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mrs Ivy Teye
        $usersByCode['LHD015'] = User::firstOrCreate(
            ['email' => 'lhd015@lmi-group.local'],
            [
                'name'     => 'Ivy Teye',
                'password' => Hash::make('0247663490'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD015'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD015'],
            [
                'first_name'        => 'Ivy',
                'last_name'         => 'Teye',
                'email'             => 'lhd015@lmi-group.local',
                'phone'             => '0247663490',
                'date_of_birth'     => '1990-07-02',
                'hire_date'         => '2023-08-15',
                'employment_status' => 'active',
                'job_title'         => 'CL',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHD015']->id,
                'department_id'     => $departments['ADM__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Seth Avornyo
        $usersByCode['LHD025'] = User::firstOrCreate(
            ['email' => 'lhd025@lmi-group.local'],
            [
                'name'     => 'Seth Avornyo',
                'password' => Hash::make('0535306888'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD025'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD025'],
            [
                'first_name'        => 'Seth',
                'last_name'         => 'Avornyo',
                'email'             => 'lhd025@lmi-group.local',
                'phone'             => '0535306888',
                'date_of_birth'     => '1997-10-26',
                'hire_date'         => '2024-01-16',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHD025']->id,
                'department_id'     => $departments['PM__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Festus Amoo Mensah
        $usersByCode['LHD027'] = User::firstOrCreate(
            ['email' => 'fa.mensah@lmi-landinvestments.com'],
            [
                'name'     => 'Festus Amoo Mensah',
                'password' => Hash::make('0271396556'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD027'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD027'],
            [
                'first_name'        => 'Festus',
                'last_name'         => 'Amoo Mensah',
                'email'             => 'fa.mensah@lmi-landinvestments.com',
                'phone'             => '0271396556',
                'date_of_birth'     => '1993-05-31',
                'hire_date'         => '2024-02-01',
                'employment_status' => 'active',
                'job_title'         => 'GE',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LHD027']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Francis Amofa
        $usersByCode['LHD028'] = User::firstOrCreate(
            ['email' => 'lhd028@lmi-group.local'],
            [
                'name'     => 'Francis Amofa',
                'password' => Hash::make('0205701857'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD028'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD028'],
            [
                'first_name'        => 'Francis',
                'last_name'         => 'Amofa',
                'email'             => 'lhd028@lmi-group.local',
                'phone'             => '0205701857',
                'date_of_birth'     => '2000-04-25',
                'hire_date'         => '2024-02-06',
                'employment_status' => 'active',
                'job_title'         => 'LABR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHD028']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Mawukoenya Joshua Woenaagbem
        $usersByCode['LHD029'] = User::firstOrCreate(
            ['email' => 'lhd029@lmi-group.local'],
            [
                'name'     => 'Mawukoenya Joshua Woenaagbem',
                'password' => Hash::make('0242679511'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD029'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD029'],
            [
                'first_name'        => 'Mawukoenya',
                'last_name'         => 'Joshua Woenaagbem',
                'email'             => 'lhd029@lmi-group.local',
                'phone'             => '0242679511',
                'date_of_birth'     => '2001-04-10',
                'hire_date'         => '2024-02-06',
                'employment_status' => 'active',
                'job_title'         => 'LABR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHD029']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Reindorf Ato Ackon
        $usersByCode['LHD030'] = User::firstOrCreate(
            ['email' => 'lhd030@lmi-group.local'],
            [
                'name'     => 'Reindorf Ato Ackon',
                'password' => Hash::make('0548205568'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD030'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD030'],
            [
                'first_name'        => 'Reindorf',
                'last_name'         => 'Ato Ackon',
                'email'             => 'lhd030@lmi-group.local',
                'phone'             => '0548205568',
                'date_of_birth'     => '1996-10-01',
                'hire_date'         => '2024-02-06',
                'employment_status' => 'active',
                'job_title'         => 'SASST',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LHD030']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Iddrisah Osmanu
        $usersByCode['LHD031'] = User::firstOrCreate(
            ['email' => 'lhd031@lmi-group.local'],
            [
                'name'     => 'Iddrisah Osmanu',
                'password' => Hash::make('0556285040'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD031'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD031'],
            [
                'first_name'        => 'Iddrisah',
                'last_name'         => 'Osmanu',
                'email'             => 'lhd031@lmi-group.local',
                'phone'             => '0556285040',
                'date_of_birth'     => '1996-11-13',
                'hire_date'         => '2024-02-12',
                'employment_status' => 'active',
                'job_title'         => 'SASST',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LHD031']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Solomon Brown Nartey
        $usersByCode['LHD032'] = User::firstOrCreate(
            ['email' => 'S.Nartey@lmi-landinvestments.com'],
            [
                'name'     => 'Solomon Brown Nartey',
                'password' => Hash::make('0271298308'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD032'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD032'],
            [
                'first_name'        => 'Solomon',
                'last_name'         => 'Brown Nartey',
                'email'             => 'S.Nartey@lmi-landinvestments.com',
                'phone'             => '0271298308',
                'date_of_birth'     => '1995-09-01',
                'hire_date'         => '2024-03-04',
                'employment_status' => 'active',
                'job_title'         => 'SSUPVR',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LHD032']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Leonard Bawa
        $usersByCode['LHD033'] = User::firstOrCreate(
            ['email' => 'lhd033@lmi-group.local'],
            [
                'name'     => 'Leonard Bawa',
                'password' => Hash::make('0242670531'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD033'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD033'],
            [
                'first_name'        => 'Leonard',
                'last_name'         => 'Bawa',
                'email'             => 'lhd033@lmi-group.local',
                'phone'             => '0242670531',
                'date_of_birth'     => '1995-05-06',
                'hire_date'         => '2024-03-04',
                'employment_status' => 'active',
                'job_title'         => 'SASST',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LHD033']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Prince Cole
        $usersByCode['LHD034'] = User::firstOrCreate(
            ['email' => 'lhd034@lmi-group.local'],
            [
                'name'     => 'Prince Cole',
                'password' => Hash::make('0543778138'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD034'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD034'],
            [
                'first_name'        => 'Prince',
                'last_name'         => 'Cole',
                'email'             => 'lhd034@lmi-group.local',
                'phone'             => '0543778138',
                'date_of_birth'     => '1992-10-04',
                'hire_date'         => '2024-03-04',
                'employment_status' => 'active',
                'job_title'         => 'SASST',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LHD034']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Kwabena Addo-Mensah
        $usersByCode['LHD035'] = User::firstOrCreate(
            ['email' => 'K.Addo-Mensah@lmi-landinvestments.com'],
            [
                'name'     => 'Kwabena Addo-Mensah',
                'password' => Hash::make('0244710223'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD035'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD035'],
            [
                'first_name'        => 'Kwabena',
                'last_name'         => 'Addo-Mensah',
                'email'             => 'K.Addo-Mensah@lmi-landinvestments.com',
                'phone'             => '0244710223',
                'date_of_birth'     => '1983-03-23',
                'hire_date'         => '2024-04-01',
                'employment_status' => 'active',
                'job_title'         => 'HOI',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LHD035']->id,
                'department_id'     => $departments['INF__DFZE']->id,
                'company_id'        => $companies['DFZE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Daniel Hadzi
        $usersByCode['LHD037'] = User::firstOrCreate(
            ['email' => 'lhd037@lmi-group.local'],
            [
                'name'     => 'Daniel Hadzi',
                'password' => Hash::make('0592411268'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD037'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD037'],
            [
                'first_name'        => 'Daniel',
                'last_name'         => 'Hadzi',
                'email'             => 'lhd037@lmi-group.local',
                'phone'             => '0592411268',
                'date_of_birth'     => '2002-06-06',
                'hire_date'         => '2024-07-01',
                'employment_status' => 'active',
                'job_title'         => 'IC',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LHD037']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Timothy Bernard Asante-Quaye Arde-Acquah
        $usersByCode['LHD038'] = User::firstOrCreate(
            ['email' => 'T.Arde-Acquah@lmi-landinvestments.com'],
            [
                'name'     => 'Timothy Bernard Asante-Quaye Arde-Acquah',
                'password' => Hash::make('0200463735'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD038'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD038'],
            [
                'first_name'        => 'Timothy',
                'last_name'         => 'Bernard Asante-Quaye Arde-Acquah',
                'email'             => 'T.Arde-Acquah@lmi-landinvestments.com',
                'phone'             => '0200463735',
                'date_of_birth'     => '1995-06-22',
                'hire_date'         => '2024-07-15',
                'employment_status' => 'active',
                'job_title'         => 'IRA',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['LHD038']->id,
                'department_id'     => $departments['MC__DFZE']->id,
                'company_id'        => $companies['DFZE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Ato Kwamena Arhin
        $usersByCode['LHD041'] = User::firstOrCreate(
            ['email' => 'a.arhin@lmi-landinvestments.com'],
            [
                'name'     => 'Ato Kwamena Arhin',
                'password' => Hash::make('0548251645'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD041'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD041'],
            [
                'first_name'        => 'Ato',
                'last_name'         => 'Kwamena Arhin',
                'email'             => 'a.arhin@lmi-landinvestments.com',
                'phone'             => '0548251645',
                'date_of_birth'     => '1992-07-18',
                'hire_date'         => '2025-04-01',
                'employment_status' => 'active',
                'job_title'         => 'GE',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['LHD041']->id,
                'department_id'     => $departments['INF__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Ms Abigail Afavi Emefa Agbezudor
        $usersByCode['LHD042'] = User::firstOrCreate(
            ['email' => 'a.agbezudor@lmi-landinvestments.com'],
            [
                'name'     => 'Abigail Afavi Emefa Agbezudor',
                'password' => Hash::make('0266600096'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD042'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD042'],
            [
                'first_name'        => 'Abigail',
                'last_name'         => 'Afavi Emefa Agbezudor',
                'email'             => 'a.agbezudor@lmi-landinvestments.com',
                'phone'             => '0266600096',
                'date_of_birth'     => '1996-11-08',
                'hire_date'         => '2025-05-12',
                'employment_status' => 'active',
                'job_title'         => 'DMO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHD042']->id,
                'department_id'     => $departments['MC__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Abraham Tette Anani
        $usersByCode['LHD043'] = User::firstOrCreate(
            ['email' => 'abrahamotu67@gmail.com'],
            [
                'name'     => 'Abraham Tette Anani',
                'password' => Hash::make('0241472294'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD043'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD043'],
            [
                'first_name'        => 'Abraham',
                'last_name'         => 'Tette Anani',
                'email'             => 'abrahamotu67@gmail.com',
                'phone'             => '0241472294',
                'date_of_birth'     => '2002-05-01',
                'hire_date'         => '2025-11-20',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHD043']->id,
                'department_id'     => $departments['PM__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Yaw Gyebi Twumasi
        $usersByCode['LHD046'] = User::firstOrCreate(
            ['email' => 'y.twumasi@lmi-landinvestments.com'],
            [
                'name'     => 'Yaw Gyebi Twumasi',
                'password' => Hash::make('0265210901'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD046'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD046'],
            [
                'first_name'        => 'Yaw',
                'last_name'         => 'Gyebi Twumasi',
                'email'             => 'y.twumasi@lmi-landinvestments.com',
                'phone'             => '0265210901',
                'date_of_birth'     => '1994-05-26',
                'hire_date'         => '2026-02-16',
                'employment_status' => 'active',
                'job_title'         => 'NBO',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['LHD046']->id,
                'department_id'     => $departments['NB__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Desmond Dadzie
        $usersByCode['LHD047'] = User::firstOrCreate(
            ['email' => 'd.dadzie@lmi-landinvestments.com'],
            [
                'name'     => 'Desmond Dadzie',
                'password' => Hash::make('0245156651'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHD047'] = Employee::firstOrCreate(
            ['employee_id' => 'LHD047'],
            [
                'first_name'        => 'Desmond',
                'last_name'         => 'Dadzie',
                'email'             => 'd.dadzie@lmi-landinvestments.com',
                'phone'             => '0245156651',
                'date_of_birth'     => '1995-09-11',
                'hire_date'         => '2026-03-16',
                'employment_status' => 'active',
                'job_title'         => 'QSYR',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['LHD047']->id,
                'department_id'     => $departments['QS__DIC']->id,
                'company_id'        => $companies['DIC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Eugene Awadzinu
        $usersByCode['LHI021'] = User::firstOrCreate(
            ['email' => 'lhi021@lmi-group.local'],
            [
                'name'     => 'Eugene Awadzinu',
                'password' => Hash::make('0543424731'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI021'] = Employee::firstOrCreate(
            ['employee_id' => 'LHI021'],
            [
                'first_name'        => 'Eugene',
                'last_name'         => 'Awadzinu',
                'email'             => 'lhi021@lmi-group.local',
                'phone'             => '0543424731',
                'date_of_birth'     => '1998-12-12',
                'hire_date'         => '2023-04-19',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI021']->id,
                'department_id'     => $departments['PM__DFZE']->id,
                'company_id'        => $companies['DFZE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Kelvin Debrah
        $usersByCode['LHI044'] = User::firstOrCreate(
            ['email' => 'lhi044@lmi-group.local'],
            [
                'name'     => 'Kelvin Debrah',
                'password' => Hash::make('0540492609'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI044'] = Employee::firstOrCreate(
            ['employee_id' => 'LHI044'],
            [
                'first_name'        => 'Kelvin',
                'last_name'         => 'Debrah',
                'email'             => 'lhi044@lmi-group.local',
                'phone'             => '0540492609',
                'date_of_birth'     => '2005-10-11',
                'hire_date'         => '2026-01-19',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI044']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Christian Boateng
        $usersByCode['LHI045'] = User::firstOrCreate(
            ['email' => 'Christianboateng484@gmail.com'],
            [
                'name'     => 'Christian Boateng',
                'password' => Hash::make('0246370110'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHI045'] = Employee::firstOrCreate(
            ['employee_id' => 'LHI045'],
            [
                'first_name'        => 'Christian',
                'last_name'         => 'Boateng',
                'email'             => 'Christianboateng484@gmail.com',
                'phone'             => '0246370110',
                'date_of_birth'     => '2003-11-05',
                'hire_date'         => '2026-01-19',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHI045']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Emmanuel Kwakye
        $usersByCode['LHO004'] = User::firstOrCreate(
            ['email' => 'e.kwakye@lmi-landinvestments.com'],
            [
                'name'     => 'Emmanuel Kwakye',
                'password' => Hash::make('0543214186'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO004'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO004'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Kwakye',
                'email'             => 'e.kwakye@lmi-landinvestments.com',
                'phone'             => '0543214186',
                'date_of_birth'     => '1997-02-12',
                'hire_date'         => '2021-09-01',
                'employment_status' => 'active',
                'job_title'         => 'PM',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['LHO004']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Ms Priscilla Adutwumwaa Akuamoah
        $usersByCode['LHO005'] = User::firstOrCreate(
            ['email' => 'p.akuamoah@lmi-landinvestments.com'],
            [
                'name'     => 'Priscilla Adutwumwaa Akuamoah',
                'password' => Hash::make('0543953339'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO005'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO005'],
            [
                'first_name'        => 'Priscilla',
                'last_name'         => 'Adutwumwaa Akuamoah',
                'email'             => 'p.akuamoah@lmi-landinvestments.com',
                'phone'             => '0543953339',
                'date_of_birth'     => '1998-10-08',
                'hire_date'         => '2021-01-09',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHO005']->id,
                'department_id'     => $departments['FA__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Aaron Nana Ampaw Boateng
        $usersByCode['LHO009'] = User::firstOrCreate(
            ['email' => 'a.boateng@lmi-landinvestments.com'],
            [
                'name'     => 'Aaron Nana Ampaw Boateng',
                'password' => Hash::make('0245825504'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO009'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO009'],
            [
                'first_name'        => 'Aaron',
                'last_name'         => 'Nana Ampaw Boateng',
                'email'             => 'a.boateng@lmi-landinvestments.com',
                'phone'             => '0245825504',
                'date_of_birth'     => '1988-11-11',
                'hire_date'         => '2021-07-05',
                'employment_status' => 'active',
                'job_title'         => 'CA',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LHO009']->id,
                'department_id'     => $departments['MC__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Ms Barbara Bedu-Addo
        $usersByCode['LHO010'] = User::firstOrCreate(
            ['email' => 'b.bedu-addo@lmi-landinvestments.com'],
            [
                'name'     => 'Barbara Bedu-Addo',
                'password' => Hash::make('0209051985'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO010'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO010'],
            [
                'first_name'        => 'Barbara',
                'last_name'         => 'Bedu-Addo',
                'email'             => 'b.bedu-addo@lmi-landinvestments.com',
                'phone'             => '0209051985',
                'date_of_birth'     => '1987-03-29',
                'hire_date'         => '2021-07-05',
                'employment_status' => 'active',
                'job_title'         => 'ADMO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHO010']->id,
                'department_id'     => $departments['ADM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mrs Nana Yaa Safo-Kwakye
        $usersByCode['LHO013'] = User::firstOrCreate(
            ['email' => 'ny.safo-kwakye@lmi-landinvestments.com'],
            [
                'name'     => 'Nana Yaa Safo-Kwakye',
                'password' => Hash::make('0504733047'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO013'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO013'],
            [
                'first_name'        => 'Nana',
                'last_name'         => 'Yaa Safo-Kwakye',
                'email'             => 'ny.safo-kwakye@lmi-landinvestments.com',
                'phone'             => '0504733047',
                'date_of_birth'     => '1988-04-28',
                'hire_date'         => '2021-09-27',
                'employment_status' => 'active',
                'job_title'         => 'LO',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LHO013']->id,
                'department_id'     => $departments['LEG__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr John Kagbey
        $usersByCode['LHO014'] = User::firstOrCreate(
            ['email' => 'lho014@lmi-group.local'],
            [
                'name'     => 'John Kagbey',
                'password' => Hash::make('0249743828'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO014'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO014'],
            [
                'first_name'        => 'John',
                'last_name'         => 'Kagbey',
                'email'             => 'lho014@lmi-group.local',
                'phone'             => '0249743828',
                'date_of_birth'     => '1993-04-29',
                'hire_date'         => '2019-09-02',
                'employment_status' => 'active',
                'job_title'         => 'PDRV',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LHO014']->id,
                'department_id'     => $departments['ADM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Ms Sandra Burah
        $usersByCode['LHO015'] = User::firstOrCreate(
            ['email' => 's.burah@lmi-landinvestments.com'],
            [
                'name'     => 'Sandra Burah',
                'password' => Hash::make('0599049098'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO015'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO015'],
            [
                'first_name'        => 'Sandra',
                'last_name'         => 'Burah',
                'email'             => 's.burah@lmi-landinvestments.com',
                'phone'             => '0599049098',
                'date_of_birth'     => '1998-05-29',
                'hire_date'         => '2022-05-04',
                'employment_status' => 'active',
                'job_title'         => 'IVO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHO015']->id,
                'department_id'     => $departments['MC__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Ms Ernestina Ayebea Dugan
        $usersByCode['LHO018'] = User::firstOrCreate(
            ['email' => 'e.dugan@lmi-landinvestments.com'],
            [
                'name'     => 'Ernestina Ayebea Dugan',
                'password' => Hash::make('0241989305'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO018'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO018'],
            [
                'first_name'        => 'Ernestina',
                'last_name'         => 'Ayebea Dugan',
                'email'             => 'e.dugan@lmi-landinvestments.com',
                'phone'             => '0241989305',
                'date_of_birth'     => '1992-01-26',
                'hire_date'         => '2023-03-01',
                'employment_status' => 'active',
                'job_title'         => 'MCE',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LHO018']->id,
                'department_id'     => $departments['MC__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Samuel Kwame Mensah
        $usersByCode['LHO019'] = User::firstOrCreate(
            ['email' => 's.mensah@lmi-landinvestments.com'],
            [
                'name'     => 'Samuel Kwame Mensah',
                'password' => Hash::make('0501654874'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO019'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO019'],
            [
                'first_name'        => 'Samuel',
                'last_name'         => 'Kwame Mensah',
                'email'             => 's.mensah@lmi-landinvestments.com',
                'phone'             => '0501654874',
                'date_of_birth'     => '2000-05-13',
                'hire_date'         => '2023-03-01',
                'employment_status' => 'active',
                'job_title'         => 'PO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHO019']->id,
                'department_id'     => $departments['FA__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Ms Gladys Yirenkyi
        $usersByCode['LHO026'] = User::firstOrCreate(
            ['email' => 'g.yirenkyi@lmi-landinvestments.com'],
            [
                'name'     => 'Gladys Yirenkyi',
                'password' => Hash::make('0556822704'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO026'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO026'],
            [
                'first_name'        => 'Gladys',
                'last_name'         => 'Yirenkyi',
                'email'             => 'g.yirenkyi@lmi-landinvestments.com',
                'phone'             => '0556822704',
                'date_of_birth'     => '2000-04-11',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'ADMO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHO026']->id,
                'department_id'     => $departments['ADM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Christopher Addo Huago
        $usersByCode['LHO027'] = User::firstOrCreate(
            ['email' => 'c.huago@lmi-landinvestments.com'],
            [
                'name'     => 'Christopher Addo Huago',
                'password' => Hash::make('02469654994'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO027'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO027'],
            [
                'first_name'        => 'Christopher',
                'last_name'         => 'Addo Huago',
                'email'             => 'c.huago@lmi-landinvestments.com',
                'phone'             => '02469654994',
                'date_of_birth'     => '1991-10-11',
                'hire_date'         => '2024-11-01',
                'employment_status' => 'active',
                'job_title'         => 'ACCT',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['LHO027']->id,
                'department_id'     => $departments['FA__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Miss Edna Ruth Badoo
        $usersByCode['LHO028'] = User::firstOrCreate(
            ['email' => 'e.badoo@lmi-landinvestments.com'],
            [
                'name'     => 'Miss Edna Ruth Badoo',
                'password' => Hash::make('0245257739'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO028'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO028'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Edna Ruth Badoo',
                'email'             => 'e.badoo@lmi-landinvestments.com',
                'phone'             => '0245257739',
                'date_of_birth'     => '1989-01-07',
                'hire_date'         => '2024-06-01',
                'employment_status' => 'active',
                'job_title'         => 'ACCT',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LHO028']->id,
                'department_id'     => $departments['FA__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Andrew Apawudza
        $usersByCode['LHO031'] = User::firstOrCreate(
            ['email' => 'a.apawudza@lmi-landinvestments.com'],
            [
                'name'     => 'Andrew Apawudza',
                'password' => Hash::make('0269217036'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO031'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO031'],
            [
                'first_name'        => 'Andrew',
                'last_name'         => 'Apawudza',
                'email'             => 'a.apawudza@lmi-landinvestments.com',
                'phone'             => '0269217036',
                'date_of_birth'     => '1992-05-11',
                'hire_date'         => '2019-12-09',
                'employment_status' => 'active',
                'job_title'         => 'FABP',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LHO031']->id,
                'department_id'     => $departments['FA__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Ms Miriam Nartey
        $usersByCode['LHO033'] = User::firstOrCreate(
            ['email' => 'lho033@lmi-group.local'],
            [
                'name'     => 'Miriam Nartey',
                'password' => Hash::make('0535673365'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO033'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO033'],
            [
                'first_name'        => 'Miriam',
                'last_name'         => 'Nartey',
                'email'             => 'lho033@lmi-group.local',
                'phone'             => '0535673365',
                'date_of_birth'     => '2006-08-27',
                'hire_date'         => '2025-05-12',
                'employment_status' => 'active',
                'job_title'         => 'CL',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHO033']->id,
                'department_id'     => $departments['ADM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Raymond Festus Anderson
        $usersByCode['LHO034'] = User::firstOrCreate(
            ['email' => 'r.anderson@lmi-landinvestments.com'],
            [
                'name'     => 'Raymond Festus Anderson',
                'password' => Hash::make('0506911059'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO034'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO034'],
            [
                'first_name'        => 'Raymond',
                'last_name'         => 'Festus Anderson',
                'email'             => 'r.anderson@lmi-landinvestments.com',
                'phone'             => '0506911059',
                'date_of_birth'     => '1992-07-16',
                'hire_date'         => '2025-07-14',
                'employment_status' => 'active',
                'job_title'         => 'PMO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHO034']->id,
                'department_id'     => $departments['PM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Franklin Boateng
        $usersByCode['LHO035'] = User::firstOrCreate(
            ['email' => 'f.boateng@lmi-landinvestments.com'],
            [
                'name'     => 'Franklin Boateng',
                'password' => Hash::make('0244968041'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO035'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO035'],
            [
                'first_name'        => 'Franklin',
                'last_name'         => 'Boateng',
                'email'             => 'f.boateng@lmi-landinvestments.com',
                'phone'             => '0244968041',
                'date_of_birth'     => '1977-08-21',
                'hire_date'         => '2017-03-02',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHO035']->id,
                'department_id'     => $departments['FA__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr James Batong-Hor
        $usersByCode['LHO036'] = User::firstOrCreate(
            ['email' => 'j.batong-hor@lmi-landinvestments.com'],
            [
                'name'     => 'James Batong-Hor',
                'password' => Hash::make('0244591486'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO036'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO036'],
            [
                'first_name'        => 'James',
                'last_name'         => 'Batong-Hor',
                'email'             => 'j.batong-hor@lmi-landinvestments.com',
                'phone'             => '0244591486',
                'date_of_birth'     => '1973-04-19',
                'hire_date'         => '2025-07-28',
                'employment_status' => 'active',
                'job_title'         => 'GMO',
                'job_grade'         => '12',
                'user_id'           => $usersByCode['LHO036']->id,
                'department_id'     => $departments['GM__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Ms Benedicta Ayaaba Achidago
        $usersByCode['LHO037'] = User::firstOrCreate(
            ['email' => 'b.achidago@lmi-landinvestments.com'],
            [
                'name'     => 'Benedicta Ayaaba Achidago',
                'password' => Hash::make('0209299693'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHO037'] = Employee::firstOrCreate(
            ['employee_id' => 'LHO037'],
            [
                'first_name'        => 'Benedicta',
                'last_name'         => 'Ayaaba Achidago',
                'email'             => 'b.achidago@lmi-landinvestments.com',
                'phone'             => '0209299693',
                'date_of_birth'     => '1989-08-25',
                'hire_date'         => '2025-11-03',
                'employment_status' => 'active',
                'job_title'         => 'HRBP',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LHO037']->id,
                'department_id'     => $departments['HR__OCT']->id,
                'company_id'        => $companies['OCT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LA']->id,
            ]
        );

        // Mr Kojo Botsio Aduhene
        $usersByCode['LHQ001'] = User::firstOrCreate(
            ['email' => 'k.aduhene@lmi-ghana.com'],
            [
                'name'     => 'Kojo Botsio Aduhene',
                'password' => Hash::make('0244310645'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ001'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ001'],
            [
                'first_name'        => 'Kojo',
                'last_name'         => 'Botsio Aduhene',
                'email'             => 'k.aduhene@lmi-ghana.com',
                'phone'             => '0244310645',
                'date_of_birth'     => '1960-05-27',
                'hire_date'         => '1998-01-04',
                'employment_status' => 'active',
                'job_title'         => 'CEO',
                'job_grade'         => '15',
                'user_id'           => $usersByCode['LHQ001']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mrs Mary Asabea Akuamoah Addo
        $usersByCode['LHQ002'] = User::firstOrCreate(
            ['email' => 'm.addo@lmi-ghana.com'],
            [
                'name'     => 'Mary Asabea Akuamoah Addo',
                'password' => Hash::make('0244571822'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ002'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ002'],
            [
                'first_name'        => 'Mary',
                'last_name'         => 'Asabea Akuamoah Addo',
                'email'             => 'm.addo@lmi-ghana.com',
                'phone'             => '0244571822',
                'date_of_birth'     => '1977-10-26',
                'hire_date'         => '1998-12-01',
                'employment_status' => 'active',
                'job_title'         => 'TO',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['LHQ002']->id,
                'department_id'     => $departments['TRE__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Ms Annabelle Obeng-Frimpong
        $usersByCode['LHQ007'] = User::firstOrCreate(
            ['email' => 'a.obeng-frimpong@lmi-ghana.com'],
            [
                'name'     => 'Annabelle Obeng-Frimpong',
                'password' => Hash::make('0243444422'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ007'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ007'],
            [
                'first_name'        => 'Annabelle',
                'last_name'         => 'Obeng-Frimpong',
                'email'             => 'a.obeng-frimpong@lmi-ghana.com',
                'phone'             => '0243444422',
                'date_of_birth'     => '1988-09-25',
                'hire_date'         => '2012-10-01',
                'employment_status' => 'active',
                'job_title'         => 'BC',
                'job_grade'         => '14',
                'user_id'           => $usersByCode['LHQ007']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Efirim Nana Yaw Afful
        $usersByCode['LHQ008'] = User::firstOrCreate(
            ['email' => 'e.afful@lmi-ghana.com'],
            [
                'name'     => 'Efirim Nana Yaw Afful',
                'password' => Hash::make('0242721072'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ008'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ008'],
            [
                'first_name'        => 'Efirim',
                'last_name'         => 'Nana Yaw Afful',
                'email'             => 'e.afful@lmi-ghana.com',
                'phone'             => '0242721072',
                'date_of_birth'     => '1986-07-03',
                'hire_date'         => '2013-08-12',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHQ008']->id,
                'department_id'     => $departments['FA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Eric Kwesi Tetteh
        $usersByCode['LHQ011'] = User::firstOrCreate(
            ['email' => 'e.tetteh@lmi-ghana.com'],
            [
                'name'     => 'Eric Kwesi Tetteh',
                'password' => Hash::make('0243008407'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ011'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ011'],
            [
                'first_name'        => 'Eric',
                'last_name'         => 'Kwesi Tetteh',
                'email'             => 'e.tetteh@lmi-ghana.com',
                'phone'             => '0243008407',
                'date_of_birth'     => '1979-04-09',
                'hire_date'         => '2017-03-01',
                'employment_status' => 'active',
                'job_title'         => 'JAO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHQ011']->id,
                'department_id'     => $departments['FA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Samuel Wayo
        $usersByCode['LHQ014'] = User::firstOrCreate(
            ['email' => 'lhq014@lmi-group.local'],
            [
                'name'     => 'Samuel Wayo',
                'password' => Hash::make('0549552050'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ014'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ014'],
            [
                'first_name'        => 'Samuel',
                'last_name'         => 'Wayo',
                'email'             => 'lhq014@lmi-group.local',
                'phone'             => '0549552050',
                'date_of_birth'     => '1967-04-25',
                'hire_date'         => '2018-01-11',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LHQ014']->id,
                'department_id'     => $departments['ADM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mrs Agnes Akologo Yussif
        $usersByCode['LHQ017'] = User::firstOrCreate(
            ['email' => 'a.akologo@lmi-ghana.com'],
            [
                'name'     => 'Agnes Akologo Yussif',
                'password' => Hash::make('0554303894'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ017'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ017'],
            [
                'first_name'        => 'Agnes',
                'last_name'         => 'Akologo Yussif',
                'email'             => 'a.akologo@lmi-ghana.com',
                'phone'             => '0554303894',
                'date_of_birth'     => '1994-06-17',
                'hire_date'         => '2018-09-03',
                'employment_status' => 'active',
                'job_title'         => 'ACCT',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LHQ017']->id,
                'department_id'     => $departments['FA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Ms Juliet Esi Kafui Kandamah
        $usersByCode['LHQ019'] = User::firstOrCreate(
            ['email' => 'j.kandamah@lmi-ghana.com'],
            [
                'name'     => 'Juliet Esi Kafui Kandamah',
                'password' => Hash::make('0204615598'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ019'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ019'],
            [
                'first_name'        => 'Juliet',
                'last_name'         => 'Esi Kafui Kandamah',
                'email'             => 'j.kandamah@lmi-ghana.com',
                'phone'             => '0204615598',
                'date_of_birth'     => '1993-01-10',
                'hire_date'         => '2018-03-12',
                'employment_status' => 'active',
                'job_title'         => 'PACEO',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LHQ019']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Richard Obosu
        $usersByCode['LHQ021'] = User::firstOrCreate(
            ['email' => 'lhq021@lmi-group.local'],
            [
                'name'     => 'Richard Obosu',
                'password' => Hash::make('0240662885'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ021'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ021'],
            [
                'first_name'        => 'Richard',
                'last_name'         => 'Obosu',
                'email'             => 'lhq021@lmi-group.local',
                'phone'             => '0240662885',
                'date_of_birth'     => '1990-08-30',
                'hire_date'         => '2019-10-01',
                'employment_status' => 'active',
                'job_title'         => 'DRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LHQ021']->id,
                'department_id'     => $departments['ADM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Isaac Korankye
        $usersByCode['LHQ023'] = User::firstOrCreate(
            ['email' => 'lhq023@lmi-group.local'],
            [
                'name'     => 'Isaac Korankye',
                'password' => Hash::make('0244841412'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ023'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ023'],
            [
                'first_name'        => 'Isaac',
                'last_name'         => 'Korankye',
                'email'             => 'lhq023@lmi-group.local',
                'phone'             => '0244841412',
                'date_of_birth'     => '1982-07-21',
                'hire_date'         => '2017-04-01',
                'employment_status' => 'active',
                'job_title'         => 'DRVCEO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LHQ023']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Nelson Doe Avorkliyah
        $usersByCode['LHQ024'] = User::firstOrCreate(
            ['email' => 'n.avorkliyah@lmi-ghana.com'],
            [
                'name'     => 'Nelson Doe Avorkliyah',
                'password' => Hash::make('0245229508'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ024'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ024'],
            [
                'first_name'        => 'Nelson',
                'last_name'         => 'Doe Avorkliyah',
                'email'             => 'n.avorkliyah@lmi-ghana.com',
                'phone'             => '0245229508',
                'date_of_birth'     => '1988-03-18',
                'hire_date'         => '2017-08-16',
                'employment_status' => 'active',
                'job_title'         => 'APO',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LHQ024']->id,
                'department_id'     => $departments['FA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Divine Yao Awudi
        $usersByCode['LHQ033'] = User::firstOrCreate(
            ['email' => 'd.awudi@lmi-ghana.com'],
            [
                'name'     => 'Divine Yao Awudi',
                'password' => Hash::make('0207356213'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ033'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ033'],
            [
                'first_name'        => 'Divine',
                'last_name'         => 'Yao Awudi',
                'email'             => 'd.awudi@lmi-ghana.com',
                'phone'             => '0207356213',
                'date_of_birth'     => '1988-09-01',
                'hire_date'         => '2021-08-02',
                'employment_status' => 'active',
                'job_title'         => 'HIA',
                'job_grade'         => '11',
                'user_id'           => $usersByCode['LHQ033']->id,
                'department_id'     => $departments['IA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr George Donkor
        $usersByCode['LHQ039'] = User::firstOrCreate(
            ['email' => 'lhq039@lmi-group.local'],
            [
                'name'     => 'George Donkor',
                'password' => Hash::make('0243565850'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ039'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ039'],
            [
                'first_name'        => 'George',
                'last_name'         => 'Donkor',
                'email'             => 'lhq039@lmi-group.local',
                'phone'             => '0243565850',
                'date_of_birth'     => '1966-02-14',
                'hire_date'         => '2022-01-01',
                'employment_status' => 'active',
                'job_title'         => 'DRVIA',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LHQ039']->id,
                'department_id'     => $departments['ADM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mrs Lilly Seyram Kwakwa-Sarpong
        $usersByCode['LHQ041'] = User::firstOrCreate(
            ['email' => 'l.kwakwa-sarpong@lmi-ghana.com'],
            [
                'name'     => 'Lilly Seyram Kwakwa-Sarpong',
                'password' => Hash::make('0243864169'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ041'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ041'],
            [
                'first_name'        => 'Lilly',
                'last_name'         => 'Seyram Kwakwa-Sarpong',
                'email'             => 'l.kwakwa-sarpong@lmi-ghana.com',
                'phone'             => '0243864169',
                'date_of_birth'     => '1985-10-21',
                'hire_date'         => '2022-03-01',
                'employment_status' => 'active',
                'job_title'         => 'GHHR',
                'job_grade'         => '12',
                'user_id'           => $usersByCode['LHQ041']->id,
                'department_id'     => $departments['HR__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mrs Anna Duah-Owusu
        $usersByCode['LHQ051'] = User::firstOrCreate(
            ['email' => 'a.duah@lmi-ghana.com'],
            [
                'name'     => 'Anna Duah-Owusu',
                'password' => Hash::make('0240344637'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ051'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ051'],
            [
                'first_name'        => 'Anna',
                'last_name'         => 'Duah-Owusu',
                'email'             => 'a.duah@lmi-ghana.com',
                'phone'             => '0240344637',
                'date_of_birth'     => '1991-04-07',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'MACCT',
                'job_grade'         => '11',
                'user_id'           => $usersByCode['LHQ051']->id,
                'department_id'     => $departments['FA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Ms Nana Kadidia Toure
        $usersByCode['LHQ053'] = User::firstOrCreate(
            ['email' => 'n.toure@lmi-ghana.com'],
            [
                'name'     => 'Nana Kadidia Toure',
                'password' => Hash::make('0596672061'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ053'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ053'],
            [
                'first_name'        => 'Nana',
                'last_name'         => 'Kadidia Toure',
                'email'             => 'n.toure@lmi-ghana.com',
                'phone'             => '0596672061',
                'date_of_birth'     => '1984-03-16',
                'hire_date'         => '2023-08-01',
                'employment_status' => 'active',
                'job_title'         => 'MTHA',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHQ053']->id,
                'department_id'     => $departments['ADM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Ivan Selorm Woanyah
        $usersByCode['LHQ054'] = User::firstOrCreate(
            ['email' => 'i.woanyah@lmi-ghana.com'],
            [
                'name'     => 'Ivan Selorm Woanyah',
                'password' => Hash::make('0554354259'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ054'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ054'],
            [
                'first_name'        => 'Ivan',
                'last_name'         => 'Selorm Woanyah',
                'email'             => 'i.woanyah@lmi-ghana.com',
                'phone'             => '0554354259',
                'date_of_birth'     => '1995-09-29',
                'hire_date'         => '2023-11-01',
                'employment_status' => 'active',
                'job_title'         => 'ITAS',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LHQ054']->id,
                'department_id'     => $departments['IA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Ms Elizabeth Selassie Kumahor
        $usersByCode['LHQ057'] = User::firstOrCreate(
            ['email' => 'e.kumahor@lmi-ghana.com'],
            [
                'name'     => 'Elizabeth Selassie Kumahor',
                'password' => Hash::make('0556437576'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ057'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ057'],
            [
                'first_name'        => 'Elizabeth',
                'last_name'         => 'Selassie Kumahor',
                'email'             => 'e.kumahor@lmi-ghana.com',
                'phone'             => '0556437576',
                'date_of_birth'     => '2001-04-23',
                'hire_date'         => '2023-11-13',
                'employment_status' => 'active',
                'job_title'         => 'HRAISS',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHQ057']->id,
                'department_id'     => $departments['HR__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Ernest Akrofi Tenkorang
        $usersByCode['LHQ058'] = User::firstOrCreate(
            ['email' => 'e.tenkorang@lmi-ghana.com'],
            [
                'name'     => 'Ernest Akrofi Tenkorang',
                'password' => Hash::make('0543660895'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ058'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ058'],
            [
                'first_name'        => 'Ernest',
                'last_name'         => 'Akrofi Tenkorang',
                'email'             => 'e.tenkorang@lmi-ghana.com',
                'phone'             => '0543660895',
                'date_of_birth'     => '1994-04-27',
                'hire_date'         => '2023-11-15',
                'employment_status' => 'active',
                'job_title'         => 'FSSO',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['LHQ058']->id,
                'department_id'     => $departments['FA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Prince Amakye
        $usersByCode['LHQ059'] = User::firstOrCreate(
            ['email' => 'lhq059@lmi-group.local'],
            [
                'name'     => 'Prince Amakye',
                'password' => Hash::make('0246413820'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ059'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ059'],
            [
                'first_name'        => 'Prince',
                'last_name'         => 'Amakye',
                'email'             => 'lhq059@lmi-group.local',
                'phone'             => '0246413820',
                'date_of_birth'     => '1987-09-14',
                'hire_date'         => '2024-01-22',
                'employment_status' => 'active',
                'job_title'         => 'DR',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LHQ059']->id,
                'department_id'     => $departments['ADM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Frederick  Darko
        $usersByCode['LHQ060'] = User::firstOrCreate(
            ['email' => 'f.darko@lmi-ghana.com'],
            [
                'name'     => 'Frederick Darko',
                'password' => Hash::make('0543928271'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ060'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ060'],
            [
                'first_name'        => 'Frederick',
                'last_name'         => 'Darko',
                'email'             => 'f.darko@lmi-ghana.com',
                'phone'             => '0543928271',
                'date_of_birth'     => '1988-10-17',
                'hire_date'         => '2023-09-01',
                'employment_status' => 'active',
                'job_title'         => 'CACCT',
                'job_grade'         => '12',
                'user_id'           => $usersByCode['LHQ060']->id,
                'department_id'     => $departments['FA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Kwadwo Dankwah Amponsah
        $usersByCode['LHQ062'] = User::firstOrCreate(
            ['email' => 'k.amponsah@lmi-ghana.com'],
            [
                'name'     => 'Kwadwo Dankwah Amponsah',
                'password' => Hash::make('0248843360'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ062'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ062'],
            [
                'first_name'        => 'Kwadwo',
                'last_name'         => 'Dankwah Amponsah',
                'email'             => 'k.amponsah@lmi-ghana.com',
                'phone'             => '0248843360',
                'date_of_birth'     => '1991-05-27',
                'hire_date'         => '2023-10-01',
                'employment_status' => 'active',
                'job_title'         => 'HROPLD',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LHQ062']->id,
                'department_id'     => $departments['HR__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Bernard Obeng-Akrofi
        $usersByCode['LHQ064'] = User::firstOrCreate(
            ['email' => 'b.obeng-akrofi@lmi-ghana.com'],
            [
                'name'     => 'Bernard Obeng-Akrofi',
                'password' => Hash::make('0244760675'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ064'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ064'],
            [
                'first_name'        => 'Bernard',
                'last_name'         => 'Obeng-Akrofi',
                'email'             => 'b.obeng-akrofi@lmi-ghana.com',
                'phone'             => '0244760675',
                'date_of_birth'     => '1996-06-28',
                'hire_date'         => '2024-08-05',
                'employment_status' => 'active',
                'job_title'         => 'IA',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['LHQ064']->id,
                'department_id'     => $departments['IA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Ms Florence Audrey Nyarkoa Okyere
        $usersByCode['LHQ065'] = User::firstOrCreate(
            ['email' => 'f.okyere@lmi-ghana.com'],
            [
                'name'     => 'Florence Audrey Nyarkoa Okyere',
                'password' => Hash::make('0560297114'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ065'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ065'],
            [
                'first_name'        => 'Florence',
                'last_name'         => 'Audrey Nyarkoa Okyere',
                'email'             => 'f.okyere@lmi-ghana.com',
                'phone'             => '0560297114',
                'date_of_birth'     => '2001-07-13',
                'hire_date'         => '2024-08-14',
                'employment_status' => 'active',
                'job_title'         => 'MTGM',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHQ065']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Moses Governor Bisilki
        $usersByCode['LHQ066'] = User::firstOrCreate(
            ['email' => 'g.bisilki@lmi-ghana.com'],
            [
                'name'     => 'Moses Governor Bisilki',
                'password' => Hash::make('0542835955'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ066'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ066'],
            [
                'first_name'        => 'Moses',
                'last_name'         => 'Governor Bisilki',
                'email'             => 'g.bisilki@lmi-ghana.com',
                'phone'             => '0542835955',
                'date_of_birth'     => '1991-05-10',
                'hire_date'         => '2024-09-16',
                'employment_status' => 'active',
                'job_title'         => 'IA',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['LHQ066']->id,
                'department_id'     => $departments['IA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Ms Rebecca Ekua Quayson
        $usersByCode['LHQ068'] = User::firstOrCreate(
            ['email' => 'r.quayson@lmi-ghana.com'],
            [
                'name'     => 'Rebecca Ekua Quayson',
                'password' => Hash::make('0206709597'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ068'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ068'],
            [
                'first_name'        => 'Rebecca',
                'last_name'         => 'Ekua Quayson',
                'email'             => 'r.quayson@lmi-ghana.com',
                'phone'             => '0206709597',
                'date_of_birth'     => '1997-04-30',
                'hire_date'         => '2024-10-17',
                'employment_status' => 'active',
                'job_title'         => 'ADMO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHQ068']->id,
                'department_id'     => $departments['ADM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Benjamin Etornam Akondor
        $usersByCode['LHQ070'] = User::firstOrCreate(
            ['email' => 'b.akondor@lmi-ghana.com'],
            [
                'name'     => 'Benjamin Etornam Akondor',
                'password' => Hash::make('0201381253'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ070'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ070'],
            [
                'first_name'        => 'Benjamin',
                'last_name'         => 'Etornam Akondor',
                'email'             => 'b.akondor@lmi-ghana.com',
                'phone'             => '0201381253',
                'date_of_birth'     => '2001-10-23',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'HRICS',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHQ070']->id,
                'department_id'     => $departments['HR__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Edet Ntem-Sumuah
        $usersByCode['LHQ072'] = User::firstOrCreate(
            ['email' => 'e.ntem-sumuah@lmi-ghana.com'],
            [
                'name'     => 'Edet Ntem-Sumuah',
                'password' => Hash::make('0545007972'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ072'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ072'],
            [
                'first_name'        => 'Edet',
                'last_name'         => 'Ntem-Sumuah',
                'email'             => 'e.ntem-sumuah@lmi-ghana.com',
                'phone'             => '0545007972',
                'date_of_birth'     => '2001-03-20',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'FACO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHQ072']->id,
                'department_id'     => $departments['ADM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Ali Alhassan
        $usersByCode['LHQ073'] = User::firstOrCreate(
            ['email' => 'a.alhassan@lmi-ghana.com'],
            [
                'name'     => 'Ali Alhassan',
                'password' => Hash::make('0249112914'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ073'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ073'],
            [
                'first_name'        => 'Ali',
                'last_name'         => 'Alhassan',
                'email'             => 'a.alhassan@lmi-ghana.com',
                'phone'             => '0249112914',
                'date_of_birth'     => '1996-04-11',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'AIA',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LHQ073']->id,
                'department_id'     => $departments['IA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mrs Rebecca Adjei
        $usersByCode['LHQ074'] = User::firstOrCreate(
            ['email' => 'r.adjei@lmi-ghana.com'],
            [
                'name'     => 'Rebecca Adjei',
                'password' => Hash::make('0506499009'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ074'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ074'],
            [
                'first_name'        => 'Rebecca',
                'last_name'         => 'Adjei',
                'email'             => 'r.adjei@lmi-ghana.com',
                'phone'             => '0506499009',
                'date_of_birth'     => '1993-11-17',
                'hire_date'         => '2024-12-16',
                'employment_status' => 'active',
                'job_title'         => 'CTS',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['LHQ074']->id,
                'department_id'     => $departments['FA__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Kwamina Essandoh Amoako
        $usersByCode['LHQ077'] = User::firstOrCreate(
            ['email' => 'k.amoako@lmi-ghana.com'],
            [
                'name'     => 'Kwamina Essandoh Amoako',
                'password' => Hash::make('0570948690'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ077'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ077'],
            [
                'first_name'        => 'Kwamina',
                'last_name'         => 'Essandoh Amoako',
                'email'             => 'k.amoako@lmi-ghana.com',
                'phone'             => '0570948690',
                'date_of_birth'     => '1997-03-22',
                'hire_date'         => '2025-04-14',
                'employment_status' => 'active',
                'job_title'         => 'MT_OO',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LHQ077']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Samuel Maison
        $usersByCode['LHQ078'] = User::firstOrCreate(
            ['email' => 's.maison@lmi-ghana.com'],
            [
                'name'     => 'Samuel Maison',
                'password' => Hash::make('0201539739'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ078'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ078'],
            [
                'first_name'        => 'Samuel',
                'last_name'         => 'Maison',
                'email'             => 's.maison@lmi-ghana.com',
                'phone'             => '0201539739',
                'date_of_birth'     => '1998-07-13',
                'hire_date'         => '2025-04-14',
                'employment_status' => 'active',
                'job_title'         => 'MT_OO',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LHQ078']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Nana Kwaku Okai-Mensah
        $usersByCode['LHQ079'] = User::firstOrCreate(
            ['email' => 'n.okai-mensah@lmi-ghana.com'],
            [
                'name'     => 'Nana Kwaku Okai-Mensah',
                'password' => Hash::make('0506912527'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ079'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ079'],
            [
                'first_name'        => 'Nana',
                'last_name'         => 'Kwaku Okai-Mensah',
                'email'             => 'n.okai-mensah@lmi-ghana.com',
                'phone'             => '0506912527',
                'date_of_birth'     => '2001-08-15',
                'hire_date'         => '2025-04-14',
                'employment_status' => 'active',
                'job_title'         => 'MT_OO',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LHQ079']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Ransford Asare-Kyere
        $usersByCode['LHQ080'] = User::firstOrCreate(
            ['email' => 'r.asare-kyere@lmi-ghana.com'],
            [
                'name'     => 'Ransford Asare-Kyere',
                'password' => Hash::make('0549611247'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ080'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ080'],
            [
                'first_name'        => 'Ransford',
                'last_name'         => 'Asare-Kyere',
                'email'             => 'r.asare-kyere@lmi-ghana.com',
                'phone'             => '0549611247',
                'date_of_birth'     => '1996-05-26',
                'hire_date'         => '2025-04-14',
                'employment_status' => 'active',
                'job_title'         => 'MT_OO',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LHQ080']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Ms Sedina Abla Seglah
        $usersByCode['LHQ081'] = User::firstOrCreate(
            ['email' => 's.seglah@lmi-ghana.com'],
            [
                'name'     => 'Sedina Abla Seglah',
                'password' => Hash::make('0501056879'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ081'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ081'],
            [
                'first_name'        => 'Sedina',
                'last_name'         => 'Abla Seglah',
                'email'             => 's.seglah@lmi-ghana.com',
                'phone'             => '0501056879',
                'date_of_birth'     => '1996-03-05',
                'hire_date'         => '2025-06-09',
                'employment_status' => 'active',
                'job_title'         => 'PO',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LHQ081']->id,
                'department_id'     => $departments['PRO__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr Michael Kwaku Acquah
        $usersByCode['LHQ082'] = User::firstOrCreate(
            ['email' => 'm.acquah@lmi-ghana.com'],
            [
                'name'     => 'Michael Kwaku Acquah',
                'password' => Hash::make('0240203895'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LHQ082'] = Employee::firstOrCreate(
            ['employee_id' => 'LHQ082'],
            [
                'first_name'        => 'Michael',
                'last_name'         => 'Kwaku Acquah',
                'email'             => 'm.acquah@lmi-ghana.com',
                'phone'             => '0240203895',
                'date_of_birth'     => '1998-03-11',
                'hire_date'         => '2025-09-01',
                'employment_status' => 'active',
                'job_title'         => 'MCE',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LHQ082']->id,
                'department_id'     => $departments['GM__LMI']->id,
                'company_id'        => $companies['LMI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HO']->id,
            ]
        );

        // Mr George Ampomah Banahene
        $usersByCode['LLG001'] = User::firstOrCreate(
            ['email' => 'g.banahene@lmi-logistics.com'],
            [
                'name'     => 'George Ampomah Banahene',
                'password' => Hash::make('0278354004'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLG001'] = Employee::firstOrCreate(
            ['employee_id' => 'LLG001'],
            [
                'first_name'        => 'George',
                'last_name'         => 'Ampomah Banahene',
                'email'             => 'g.banahene@lmi-logistics.com',
                'phone'             => '0278354004',
                'date_of_birth'     => '1993-10-07',
                'hire_date'         => '2018-07-01',
                'employment_status' => 'active',
                'job_title'         => 'LM',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['LLG001']->id,
                'department_id'     => $departments['LOG__LOG']->id,
                'company_id'        => $companies['LOG']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Caleb Owusu Boakye
        $usersByCode['LLG003'] = User::firstOrCreate(
            ['email' => 'c.boakye@lmi-logistics.com'],
            [
                'name'     => 'Caleb Owusu Boakye',
                'password' => Hash::make('0246073205'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLG003'] = Employee::firstOrCreate(
            ['employee_id' => 'LLG003'],
            [
                'first_name'        => 'Caleb',
                'last_name'         => 'Owusu Boakye',
                'email'             => 'c.boakye@lmi-logistics.com',
                'phone'             => '0246073205',
                'date_of_birth'     => '1992-11-18',
                'hire_date'         => '2021-01-13',
                'employment_status' => 'active',
                'job_title'         => 'FO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLG003']->id,
                'department_id'     => $departments['LOG__LOG']->id,
                'company_id'        => $companies['LOG']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Solomon Kofi Obeng
        $usersByCode['LLG005'] = User::firstOrCreate(
            ['email' => 's.obeng@lmi-logistics.com'],
            [
                'name'     => 'Solomon Kofi Obeng',
                'password' => Hash::make('024100000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLG005'] = Employee::firstOrCreate(
            ['employee_id' => 'LLG005'],
            [
                'first_name'        => 'Solomon',
                'last_name'         => 'Kofi Obeng',
                'email'             => 's.obeng@lmi-logistics.com',
                'phone'             => '024100000',
                'date_of_birth'     => '1965-08-14',
                'hire_date'         => '2022-11-01',
                'employment_status' => 'active',
                'job_title'         => 'DRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LLG005']->id,
                'department_id'     => $departments['LOG__LOG']->id,
                'company_id'        => $companies['LOG']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Ernest Awudzi Selorm Semevor Afenyo
        $usersByCode['LLG006'] = User::firstOrCreate(
            ['email' => 'llg006@lmi-group.local'],
            [
                'name'     => 'Ernest Awudzi Selorm Semevor Afenyo',
                'password' => Hash::make('0240365975'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLG006'] = Employee::firstOrCreate(
            ['employee_id' => 'LLG006'],
            [
                'first_name'        => 'Ernest',
                'last_name'         => 'Awudzi Selorm Semevor Afenyo',
                'email'             => 'llg006@lmi-group.local',
                'phone'             => '0240365975',
                'date_of_birth'     => '1989-06-23',
                'hire_date'         => '2022-08-22',
                'employment_status' => 'active',
                'job_title'         => 'FO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLG006']->id,
                'department_id'     => $departments['LOG__LOG']->id,
                'company_id'        => $companies['LOG']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Jude Kwame Dumas
        $usersByCode['LLG021'] = User::firstOrCreate(
            ['email' => 'j.dumas@lmi-logistics.com'],
            [
                'name'     => 'Jude Kwame Dumas',
                'password' => Hash::make('0505617018'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLG021'] = Employee::firstOrCreate(
            ['employee_id' => 'LLG021'],
            [
                'first_name'        => 'Jude',
                'last_name'         => 'Kwame Dumas',
                'email'             => 'j.dumas@lmi-logistics.com',
                'phone'             => '0505617018',
                'date_of_birth'     => '2001-07-14',
                'hire_date'         => '2025-10-16',
                'employment_status' => 'active',
                'job_title'         => 'CDSPE',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLG021']->id,
                'department_id'     => $departments['LOG__LOG']->id,
                'company_id'        => $companies['LOG']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Felix Nortei Palm
        $usersByCode['LLG022'] = User::firstOrCreate(
            ['email' => 'f.palm@lmi-logistics.com'],
            [
                'name'     => 'Felix Nortei Palm',
                'password' => Hash::make('0246746985'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLG022'] = Employee::firstOrCreate(
            ['employee_id' => 'LLG022'],
            [
                'first_name'        => 'Felix',
                'last_name'         => 'Nortei Palm',
                'email'             => 'f.palm@lmi-logistics.com',
                'phone'             => '0246746985',
                'date_of_birth'     => '1983-02-17',
                'hire_date'         => '2018-07-01',
                'employment_status' => 'active',
                'job_title'         => 'FO',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LLG022']->id,
                'department_id'     => $departments['LOG__LOG']->id,
                'company_id'        => $companies['LOG']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Yaw Gyebi Haizel
        $usersByCode['LLG024'] = User::firstOrCreate(
            ['email' => 'llg024@lmi-group.local'],
            [
                'name'     => 'Yaw Gyebi Haizel',
                'password' => Hash::make('0249888009'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLG024'] = Employee::firstOrCreate(
            ['employee_id' => 'LLG024'],
            [
                'first_name'        => 'Yaw',
                'last_name'         => 'Gyebi Haizel',
                'email'             => 'llg024@lmi-group.local',
                'phone'             => '0249888009',
                'date_of_birth'     => '1977-04-05',
                'hire_date'         => '2026-03-02',
                'employment_status' => 'active',
                'job_title'         => 'PDRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LLG024']->id,
                'department_id'     => $departments['LOG__LOG']->id,
                'company_id'        => $companies['LOG']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mrs Agatha Bremann
        $usersByCode['LLW001'] = User::firstOrCreate(
            ['email' => 'a.bremann@lmi-logistics.com'],
            [
                'name'     => 'Agatha Bremann',
                'password' => Hash::make('0243670458'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW001'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW001'],
            [
                'first_name'        => 'Agatha',
                'last_name'         => 'Bremann',
                'email'             => 'a.bremann@lmi-logistics.com',
                'phone'             => '0243670458',
                'date_of_birth'     => '1969-09-21',
                'hire_date'         => '1999-01-01',
                'employment_status' => 'active',
                'job_title'         => 'STS',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LLW001']->id,
                'department_id'     => $departments['GM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Emmanuel Apotae Manu
        $usersByCode['LLW007'] = User::firstOrCreate(
            ['email' => 'e.apotae-manu@lmi-logistics.com'],
            [
                'name'     => 'Emmanuel Apotae Manu',
                'password' => Hash::make('0242773738'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW007'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW007'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Apotae Manu',
                'email'             => 'e.apotae-manu@lmi-logistics.com',
                'phone'             => '0242773738',
                'date_of_birth'     => '1977-02-16',
                'hire_date'         => '2020-10-01',
                'employment_status' => 'active',
                'job_title'         => 'MD',
                'job_grade'         => '14',
                'user_id'           => $usersByCode['LLW007']->id,
                'department_id'     => $departments['GM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mrs Lydia Boakyewaa Adjei
        $usersByCode['LLW008'] = User::firstOrCreate(
            ['email' => 'l.adjei@lmi-logistics.com'],
            [
                'name'     => 'Lydia Boakyewaa Adjei',
                'password' => Hash::make('0248389332'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW008'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW008'],
            [
                'first_name'        => 'Lydia',
                'last_name'         => 'Boakyewaa Adjei',
                'email'             => 'l.adjei@lmi-logistics.com',
                'phone'             => '0248389332',
                'date_of_birth'     => '1991-12-29',
                'hire_date'         => '2021-09-01',
                'employment_status' => 'active',
                'job_title'         => 'SMM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LLW008']->id,
                'department_id'     => $departments['SM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Nelson Kweku Bansah
        $usersByCode['LLW009'] = User::firstOrCreate(
            ['email' => 'llw009@lmi-group.local'],
            [
                'name'     => 'Nelson Kweku Bansah',
                'password' => Hash::make('0550748112'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW009'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW009'],
            [
                'first_name'        => 'Nelson',
                'last_name'         => 'Kweku Bansah',
                'email'             => 'llw009@lmi-group.local',
                'phone'             => '0550748112',
                'date_of_birth'     => '1984-07-25',
                'hire_date'         => '2021-09-01',
                'employment_status' => 'active',
                'job_title'         => 'FOP',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LLW009']->id,
                'department_id'     => $departments['WAR__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Kenneth Kofi Boateng
        $usersByCode['LLW010'] = User::firstOrCreate(
            ['email' => 'k.boateng@lmi-logistics.com'],
            [
                'name'     => 'Kenneth Kofi Boateng',
                'password' => Hash::make('0550121757'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW010'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW010'],
            [
                'first_name'        => 'Kenneth',
                'last_name'         => 'Kofi Boateng',
                'email'             => 'k.boateng@lmi-logistics.com',
                'phone'             => '0550121757',
                'date_of_birth'     => '1997-05-30',
                'hire_date'         => '2021-09-01',
                'employment_status' => 'active',
                'job_title'         => 'PJCTO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLW010']->id,
                'department_id'     => $departments['P&F__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Felix Obuobi Akotuah
        $usersByCode['LLW017'] = User::firstOrCreate(
            ['email' => 'f.akotuah@lmi-logistics.com'],
            [
                'name'     => 'Felix Obuobi Akotuah',
                'password' => Hash::make('0547888667'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW017'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW017'],
            [
                'first_name'        => 'Felix',
                'last_name'         => 'Obuobi Akotuah',
                'email'             => 'f.akotuah@lmi-logistics.com',
                'phone'             => '0547888667',
                'date_of_birth'     => '1990-07-12',
                'hire_date'         => '2023-04-03',
                'employment_status' => 'active',
                'job_title'         => 'SSUPP',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['LLW017']->id,
                'department_id'     => $departments['SM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Ms Debora Makafui Adika
        $usersByCode['LLW019'] = User::firstOrCreate(
            ['email' => 'd.adika@lmi-logistics.com'],
            [
                'name'     => 'Debora Makafui Adika',
                'password' => Hash::make('0542746581'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW019'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW019'],
            [
                'first_name'        => 'Debora',
                'last_name'         => 'Makafui Adika',
                'email'             => 'd.adika@lmi-logistics.com',
                'phone'             => '0542746581',
                'date_of_birth'     => '1999-10-05',
                'hire_date'         => '2023-07-15',
                'employment_status' => 'active',
                'job_title'         => 'FABP',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LLW019']->id,
                'department_id'     => $departments['FA__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Gabriel Dogbah
        $usersByCode['LLW022'] = User::firstOrCreate(
            ['email' => 'llw022@lmi-group.local'],
            [
                'name'     => 'Gabriel Dogbah',
                'password' => Hash::make('0243977261'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW022'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW022'],
            [
                'first_name'        => 'Gabriel',
                'last_name'         => 'Dogbah',
                'email'             => 'llw022@lmi-group.local',
                'phone'             => '0243977261',
                'date_of_birth'     => '1980-06-26',
                'hire_date'         => '2023-11-01',
                'employment_status' => 'active',
                'job_title'         => 'PDRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LLW022']->id,
                'department_id'     => $departments['WAR__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Emmanuel Kwame Prince Ansah-Albrights
        $usersByCode['LLW023'] = User::firstOrCreate(
            ['email' => 'e.ansah-albrights@lmi-logistics.com'],
            [
                'name'     => 'Emmanuel Kwame Prince Ansah-Albrights',
                'password' => Hash::make('0244299944'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW023'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW023'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Kwame Prince Ansah-Albrights',
                'email'             => 'e.ansah-albrights@lmi-logistics.com',
                'phone'             => '0244299944',
                'date_of_birth'     => '1980-06-04',
                'hire_date'         => '2023-11-01',
                'employment_status' => 'active',
                'job_title'         => 'WM',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['LLW023']->id,
                'department_id'     => $departments['WAR__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Evans Keteku
        $usersByCode['LLW025'] = User::firstOrCreate(
            ['email' => 'llw025@lmi-group.local'],
            [
                'name'     => 'Evans Keteku',
                'password' => Hash::make('0552639837'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW025'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW025'],
            [
                'first_name'        => 'Evans',
                'last_name'         => 'Keteku',
                'email'             => 'llw025@lmi-group.local',
                'phone'             => '0552639837',
                'date_of_birth'     => '1989-09-07',
                'hire_date'         => '2024-05-01',
                'employment_status' => 'active',
                'job_title'         => 'MLO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LLW025']->id,
                'department_id'     => $departments['WAR__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Henry Asiedu Boahene
        $usersByCode['LLW026'] = User::firstOrCreate(
            ['email' => 'h.boahene@lmi-logistics.com'],
            [
                'name'     => 'Henry Asiedu Boahene',
                'password' => Hash::make('0240207165'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW026'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW026'],
            [
                'first_name'        => 'Henry',
                'last_name'         => 'Asiedu Boahene',
                'email'             => 'h.boahene@lmi-logistics.com',
                'phone'             => '0240207165',
                'date_of_birth'     => '1999-02-15',
                'hire_date'         => '2023-11-01',
                'employment_status' => 'active',
                'job_title'         => 'PO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLW026']->id,
                'department_id'     => $departments['GM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Bernard Kentil Gyamfi
        $usersByCode['LLW027'] = User::firstOrCreate(
            ['email' => 'b.gyamfi@lmi-logistics.com'],
            [
                'name'     => 'Bernard Kentil Gyamfi',
                'password' => Hash::make('0541297044'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW027'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW027'],
            [
                'first_name'        => 'Bernard',
                'last_name'         => 'Kentil Gyamfi',
                'email'             => 'b.gyamfi@lmi-logistics.com',
                'phone'             => '0541297044',
                'date_of_birth'     => '1996-11-19',
                'hire_date'         => '2023-11-01',
                'employment_status' => 'active',
                'job_title'         => 'HSO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLW027']->id,
                'department_id'     => $departments['HS__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Emmanuel Agyanim Boateng
        $usersByCode['LLW029'] = User::firstOrCreate(
            ['email' => 'e.boateng@lmi-logistics.com'],
            [
                'name'     => 'Emmanuel Agyanim Boateng',
                'password' => Hash::make('0203031390'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW029'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW029'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Agyanim Boateng',
                'email'             => 'e.boateng@lmi-logistics.com',
                'phone'             => '0203031390',
                'date_of_birth'     => '1994-08-29',
                'hire_date'         => '2024-03-01',
                'employment_status' => 'active',
                'job_title'         => 'FSE',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['LLW029']->id,
                'department_id'     => $departments['SM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Ms Barbara Broni - Kuranchie
        $usersByCode['LLW030'] = User::firstOrCreate(
            ['email' => 'b.broni-kuranchie@lmi-logistics.com'],
            [
                'name'     => 'Barbara Broni - Kuranchie',
                'password' => Hash::make('0241483460'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW030'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW030'],
            [
                'first_name'        => 'Barbara',
                'last_name'         => 'Broni - Kuranchie',
                'email'             => 'b.broni-kuranchie@lmi-logistics.com',
                'phone'             => '0241483460',
                'date_of_birth'     => '2000-05-20',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'SSUPP',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['LLW030']->id,
                'department_id'     => $departments['SM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Ms Love Okoree
        $usersByCode['LLW031'] = User::firstOrCreate(
            ['email' => 'l.okoree@lmi-logistics.com'],
            [
                'name'     => 'Love Okoree',
                'password' => Hash::make('0552275070'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW031'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW031'],
            [
                'first_name'        => 'Love',
                'last_name'         => 'Okoree',
                'email'             => 'l.okoree@lmi-logistics.com',
                'phone'             => '0552275070',
                'date_of_birth'     => '2001-09-23',
                'hire_date'         => '2024-11-01',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLW031']->id,
                'department_id'     => $departments['FA__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Ms Deborah Ampofowaa
        $usersByCode['LLW032'] = User::firstOrCreate(
            ['email' => 'd.ampofowaa@lmi-logistics.com'],
            [
                'name'     => 'Deborah Ampofowaa',
                'password' => Hash::make('0558586291'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW032'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW032'],
            [
                'first_name'        => 'Deborah',
                'last_name'         => 'Ampofowaa',
                'email'             => 'd.ampofowaa@lmi-logistics.com',
                'phone'             => '0558586291',
                'date_of_birth'     => '1999-05-22',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'PAMD',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['LLW032']->id,
                'department_id'     => $departments['GM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Ms Yaa Ahenkorah Aduhene
        $usersByCode['LLW036'] = User::firstOrCreate(
            ['email' => 'y.aduhene@lmi-logistics.com'],
            [
                'name'     => 'Yaa Ahenkorah Aduhene',
                'password' => Hash::make('0550202014'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW036'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW036'],
            [
                'first_name'        => 'Yaa',
                'last_name'         => 'Ahenkorah Aduhene',
                'email'             => 'y.aduhene@lmi-logistics.com',
                'phone'             => '0550202014',
                'date_of_birth'     => '2001-02-15',
                'hire_date'         => '2025-04-02',
                'employment_status' => 'active',
                'job_title'         => 'TS&FD',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLW036']->id,
                'department_id'     => $departments['SM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Emmanuel Nartey
        $usersByCode['LLW037'] = User::firstOrCreate(
            ['email' => 'llw037@lmi-group.local'],
            [
                'name'     => 'Emmanuel Nartey',
                'password' => Hash::make('0594879695'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW037'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW037'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Nartey',
                'email'             => 'llw037@lmi-group.local',
                'phone'             => '0594879695',
                'date_of_birth'     => '2000-09-29',
                'hire_date'         => '2025-04-02',
                'employment_status' => 'active',
                'job_title'         => 'FOP',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LLW037']->id,
                'department_id'     => $departments['WAR__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Evans Asibiri
        $usersByCode['LLW039'] = User::firstOrCreate(
            ['email' => 'E.Asibiri@lmi-logistics.com'],
            [
                'name'     => 'Evans Asibiri',
                'password' => Hash::make('0553650379'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW039'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW039'],
            [
                'first_name'        => 'Evans',
                'last_name'         => 'Asibiri',
                'email'             => 'E.Asibiri@lmi-logistics.com',
                'phone'             => '0553650379',
                'date_of_birth'     => '1998-08-05',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LLW039']->id,
                'department_id'     => $departments['FA__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Benjamin Kissi Larbi
        $usersByCode['LLW040'] = User::firstOrCreate(
            ['email' => 'b.larbi@lmi-logistics.com'],
            [
                'name'     => 'Benjamin Kissi Larbi',
                'password' => Hash::make('0544707351'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW040'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW040'],
            [
                'first_name'        => 'Benjamin',
                'last_name'         => 'Kissi Larbi',
                'email'             => 'b.larbi@lmi-logistics.com',
                'phone'             => '0544707351',
                'date_of_birth'     => '1987-01-26',
                'hire_date'         => '2025-06-09',
                'employment_status' => 'active',
                'job_title'         => 'GM',
                'job_grade'         => '12',
                'user_id'           => $usersByCode['LLW040']->id,
                'department_id'     => $departments['GM__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Cyrus Solomon Peasah
        $usersByCode['LLW042'] = User::firstOrCreate(
            ['email' => 'c.peasah@lmi-logistics.com'],
            [
                'name'     => 'Cyrus Solomon Peasah',
                'password' => Hash::make('0552723973'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LLW042'] = Employee::firstOrCreate(
            ['employee_id' => 'LLW042'],
            [
                'first_name'        => 'Cyrus',
                'last_name'         => 'Solomon Peasah',
                'email'             => 'c.peasah@lmi-logistics.com',
                'phone'             => '0552723973',
                'date_of_birth'     => '1986-05-22',
                'hire_date'         => '2025-11-03',
                'employment_status' => 'active',
                'job_title'         => 'ACCT',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['LLW042']->id,
                'department_id'     => $departments['FA__IWC']->id,
                'company_id'        => $companies['IWC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Nuhu Mensah
        $usersByCode['LPH001'] = User::firstOrCreate(
            ['email' => 'n.mensah@lmi-landinvestments.com'],
            [
                'name'     => 'Nuhu Mensah',
                'password' => Hash::make('0540579556'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH001'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH001'],
            [
                'first_name'        => 'Nuhu',
                'last_name'         => 'Mensah',
                'email'             => 'n.mensah@lmi-landinvestments.com',
                'phone'             => '0540579556',
                'date_of_birth'     => '1989-10-10',
                'hire_date'         => '2015-12-01',
                'employment_status' => 'active',
                'job_title'         => 'FLOM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['LPH001']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Miss Paulina Abokoma Amissah
        $usersByCode['LPH003'] = User::firstOrCreate(
            ['email' => 'p.amissah@lmi-landinvestments.com'],
            [
                'name'     => 'Miss Paulina Abokoma Amissah',
                'password' => Hash::make('0547308380'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH003'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH003'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Paulina Abokoma Amissah',
                'email'             => 'p.amissah@lmi-landinvestments.com',
                'phone'             => '0547308380',
                'date_of_birth'     => '1991-05-12',
                'hire_date'         => '2018-01-03',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LPH003']->id,
                'department_id'     => $departments['FA__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mrs Mercy Blaise Annor
        $usersByCode['LPH004'] = User::firstOrCreate(
            ['email' => 'm.blaise@lmi-landinvestments.com'],
            [
                'name'     => 'Mercy Blaise Annor',
                'password' => Hash::make('0549841053'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH004'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH004'],
            [
                'first_name'        => 'Mercy',
                'last_name'         => 'Blaise Annor',
                'email'             => 'm.blaise@lmi-landinvestments.com',
                'phone'             => '0549841053',
                'date_of_birth'     => '1993-12-22',
                'hire_date'         => '2018-05-15',
                'employment_status' => 'active',
                'job_title'         => 'FDBO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH004']->id,
                'department_id'     => $departments['FA__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Isaac Kofi Ntim
        $usersByCode['LPH019'] = User::firstOrCreate(
            ['email' => 'lph019@lmi-group.local'],
            [
                'name'     => 'Isaac Kofi Ntim',
                'password' => Hash::make('0246208114'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH019'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH019'],
            [
                'first_name'        => 'Isaac',
                'last_name'         => 'Kofi Ntim',
                'email'             => 'lph019@lmi-group.local',
                'phone'             => '0246208114',
                'date_of_birth'     => '1959-04-07',
                'hire_date'         => '2010-12-15',
                'employment_status' => 'active',
                'job_title'         => 'HDRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH019']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Vincent Gyan
        $usersByCode['LPH020'] = User::firstOrCreate(
            ['email' => 'lph020@lmi-group.local'],
            [
                'name'     => 'Vincent Gyan',
                'password' => Hash::make('0246454648'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH020'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH020'],
            [
                'first_name'        => 'Vincent',
                'last_name'         => 'Gyan',
                'email'             => 'lph020@lmi-group.local',
                'phone'             => '0246454648',
                'date_of_birth'     => '1986-04-26',
                'hire_date'         => '2011-01-13',
                'employment_status' => 'active',
                'job_title'         => 'DZROP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH020']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Emmanuel Kwabena Tetteh
        $usersByCode['LPH023'] = User::firstOrCreate(
            ['email' => 'lph023@lmi-group.local'],
            [
                'name'     => 'Emmanuel Kwabena Tetteh',
                'password' => Hash::make('0245853717'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH023'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH023'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Kwabena Tetteh',
                'email'             => 'lph023@lmi-group.local',
                'phone'             => '0245853717',
                'date_of_birth'     => '1985-04-16',
                'hire_date'         => '2015-07-21',
                'employment_status' => 'active',
                'job_title'         => 'BOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH023']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Godfred Odoi
        $usersByCode['LPH025'] = User::firstOrCreate(
            ['email' => 'lph025@lmi-group.local'],
            [
                'name'     => 'Godfred Odoi',
                'password' => Hash::make('0243591213'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH025'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH025'],
            [
                'first_name'        => 'Godfred',
                'last_name'         => 'Odoi',
                'email'             => 'lph025@lmi-group.local',
                'phone'             => '0243591213',
                'date_of_birth'     => '1984-04-01',
                'hire_date'         => '2021-06-01',
                'employment_status' => 'active',
                'job_title'         => 'EOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH025']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Michael Kofitoh
        $usersByCode['LPH027'] = User::firstOrCreate(
            ['email' => 'lph027@lmi-group.local'],
            [
                'name'     => 'Michael Kofitoh',
                'password' => Hash::make('0243733645'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH027'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH027'],
            [
                'first_name'        => 'Michael',
                'last_name'         => 'Kofitoh',
                'email'             => 'lph027@lmi-group.local',
                'phone'             => '0243733645',
                'date_of_birth'     => '1979-04-25',
                'hire_date'         => '2021-03-01',
                'employment_status' => 'active',
                'job_title'         => 'BBOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH027']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Adu Asare
        $usersByCode['LPH028'] = User::firstOrCreate(
            ['email' => 'lph028@lmi-group.local'],
            [
                'name'     => 'Adu Asare',
                'password' => Hash::make('0244116502'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH028'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH028'],
            [
                'first_name'        => 'Adu',
                'last_name'         => 'Asare',
                'email'             => 'lph028@lmi-group.local',
                'phone'             => '0244116502',
                'date_of_birth'     => '1972-09-20',
                'hire_date'         => '2020-11-02',
                'employment_status' => 'active',
                'job_title'         => 'PLO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH028']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Victor Kwenor
        $usersByCode['LPH035'] = User::firstOrCreate(
            ['email' => 'lph035@lmi-group.local'],
            [
                'name'     => 'Victor Kwenor',
                'password' => Hash::make('0535823672'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH035'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH035'],
            [
                'first_name'        => 'Victor',
                'last_name'         => 'Kwenor',
                'email'             => 'lph035@lmi-group.local',
                'phone'             => '0535823672',
                'date_of_birth'     => '1996-06-20',
                'hire_date'         => '2024-01-15',
                'employment_status' => 'active',
                'job_title'         => 'DZROP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH035']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Kwabena Ampomah Badu
        $usersByCode['LPH041'] = User::firstOrCreate(
            ['email' => 'k.badu@lmi-landinvestments.com'],
            [
                'name'     => 'Kwabena Ampomah Badu',
                'password' => Hash::make('0248414455'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH041'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH041'],
            [
                'first_name'        => 'Kwabena',
                'last_name'         => 'Ampomah Badu',
                'email'             => 'k.badu@lmi-landinvestments.com',
                'phone'             => '0248414455',
                'date_of_birth'     => '1993-06-08',
                'hire_date'         => '2024-03-04',
                'employment_status' => 'active',
                'job_title'         => 'FLOO',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['LPH041']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Richmond Delali Adjoda
        $usersByCode['LPH042'] = User::firstOrCreate(
            ['email' => 'r.adjoda@lmi-landinvestments.com'],
            [
                'name'     => 'Richmond Delali Adjoda',
                'password' => Hash::make('0552541097'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH042'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH042'],
            [
                'first_name'        => 'Richmond',
                'last_name'         => 'Delali Adjoda',
                'email'             => 'r.adjoda@lmi-landinvestments.com',
                'phone'             => '0552541097',
                'date_of_birth'     => '1995-04-18',
                'hire_date'         => '2024-03-04',
                'employment_status' => 'active',
                'job_title'         => 'IO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LPH042']->id,
                'department_id'     => $departments['FA__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Richard Teye
        $usersByCode['LPH047'] = User::firstOrCreate(
            ['email' => 'r.teye@lmi-landinvestments.com'],
            [
                'name'     => 'Richard Teye',
                'password' => Hash::make('0558201886'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH047'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH047'],
            [
                'first_name'        => 'Richard',
                'last_name'         => 'Teye',
                'email'             => 'r.teye@lmi-landinvestments.com',
                'phone'             => '0558201886',
                'date_of_birth'     => '1997-02-07',
                'hire_date'         => '2024-04-01',
                'employment_status' => 'active',
                'job_title'         => 'MN',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['LPH047']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Paul Nyonator
        $usersByCode['LPH054'] = User::firstOrCreate(
            ['email' => 'lph054@lmi-group.local'],
            [
                'name'     => 'Paul Nyonator',
                'password' => Hash::make('0243113715'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH054'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH054'],
            [
                'first_name'        => 'Paul',
                'last_name'         => 'Nyonator',
                'email'             => 'lph054@lmi-group.local',
                'phone'             => '0243113715',
                'date_of_birth'     => '1979-02-19',
                'hire_date'         => '2024-07-25',
                'employment_status' => 'active',
                'job_title'         => 'TPP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH054']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Peter Essien
        $usersByCode['LPH057'] = User::firstOrCreate(
            ['email' => 'lph057@lmi-group.local'],
            [
                'name'     => 'Peter Essien',
                'password' => Hash::make('0551452124'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH057'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH057'],
            [
                'first_name'        => 'Peter',
                'last_name'         => 'Essien',
                'email'             => 'lph057@lmi-group.local',
                'phone'             => '0551452124',
                'date_of_birth'     => '1992-09-27',
                'hire_date'         => '2022-06-01',
                'employment_status' => 'active',
                'job_title'         => 'COP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH057']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Alfred Kwadwo Asare
        $usersByCode['LPH060'] = User::firstOrCreate(
            ['email' => 'lph060@lmi-group.local'],
            [
                'name'     => 'Alfred Kwadwo Asare',
                'password' => Hash::make('0248541337'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH060'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH060'],
            [
                'first_name'        => 'Alfred',
                'last_name'         => 'Kwadwo Asare',
                'email'             => 'lph060@lmi-group.local',
                'phone'             => '0248541337',
                'date_of_birth'     => '2004-10-25',
                'hire_date'         => '2024-10-28',
                'employment_status' => 'active',
                'job_title'         => 'ROP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH060']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Nii Quaye Stone
        $usersByCode['LPH062'] = User::firstOrCreate(
            ['email' => 's.quaye@lmi-landinvestments.com'],
            [
                'name'     => 'Nii Quaye Stone',
                'password' => Hash::make('0240848286'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH062'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH062'],
            [
                'first_name'        => 'Nii',
                'last_name'         => 'Quaye Stone',
                'email'             => 's.quaye@lmi-landinvestments.com',
                'phone'             => '0240848286',
                'date_of_birth'     => '1989-04-14',
                'hire_date'         => '2024-05-06',
                'employment_status' => 'active',
                'job_title'         => 'DRV',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LPH062']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Emmanuel Aguzey
        $usersByCode['LPH064'] = User::firstOrCreate(
            ['email' => 'lph064@lmi-group.local'],
            [
                'name'     => 'Emmanuel Aguzey',
                'password' => Hash::make('0559285390'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH064'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH064'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Aguzey',
                'email'             => 'lph064@lmi-group.local',
                'phone'             => '0559285390',
                'date_of_birth'     => '2001-01-05',
                'hire_date'         => '2025-03-03',
                'employment_status' => 'active',
                'job_title'         => 'TPTDR',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH064']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr George Assiaw
        $usersByCode['LPH072'] = User::firstOrCreate(
            ['email' => 'lph072@lmi-group.local'],
            [
                'name'     => 'George Assiaw',
                'password' => Hash::make('0246036836'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH072'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH072'],
            [
                'first_name'        => 'George',
                'last_name'         => 'Assiaw',
                'email'             => 'lph072@lmi-group.local',
                'phone'             => '0246036836',
                'date_of_birth'     => '1999-03-09',
                'hire_date'         => '2025-04-14',
                'employment_status' => 'active',
                'job_title'         => 'WTA',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LPH072']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Jonas Romeo Anyrator
        $usersByCode['LPH076'] = User::firstOrCreate(
            ['email' => 'jonasaromeo@gmail.com'],
            [
                'name'     => 'Jonas Romeo Anyrator',
                'password' => Hash::make('0557499949'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH076'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH076'],
            [
                'first_name'        => 'Jonas',
                'last_name'         => 'Romeo Anyrator',
                'email'             => 'jonasaromeo@gmail.com',
                'phone'             => '0557499949',
                'date_of_birth'     => '1994-08-27',
                'hire_date'         => '2025-08-04',
                'employment_status' => 'active',
                'job_title'         => 'DO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH076']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Isaac Yalley
        $usersByCode['LPH078'] = User::firstOrCreate(
            ['email' => 'isaacyalley43@gmail.com'],
            [
                'name'     => 'Isaac Yalley',
                'password' => Hash::make('0535963387'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH078'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH078'],
            [
                'first_name'        => 'Isaac',
                'last_name'         => 'Yalley',
                'email'             => 'isaacyalley43@gmail.com',
                'phone'             => '0535963387',
                'date_of_birth'     => '2004-11-04',
                'hire_date'         => '2025-08-18',
                'employment_status' => 'active',
                'job_title'         => 'MCO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH078']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Nelson Atsem
        $usersByCode['LPH079'] = User::firstOrCreate(
            ['email' => 'n.atsem@lmi-landinvestments.com'],
            [
                'name'     => 'Nelson Atsem',
                'password' => Hash::make('0546216577'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH079'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH079'],
            [
                'first_name'        => 'Nelson',
                'last_name'         => 'Atsem',
                'email'             => 'n.atsem@lmi-landinvestments.com',
                'phone'             => '0546216577',
                'date_of_birth'     => '1976-08-04',
                'hire_date'         => '2020-09-15',
                'employment_status' => 'active',
                'job_title'         => 'GDNR',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['LPH079']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Bismark Mensah
        $usersByCode['LPH080'] = User::firstOrCreate(
            ['email' => 'lph080@lmi-group.local'],
            [
                'name'     => 'Bismark Mensah',
                'password' => Hash::make('0248756841'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH080'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH080'],
            [
                'first_name'        => 'Bismark',
                'last_name'         => 'Mensah',
                'email'             => 'lph080@lmi-group.local',
                'phone'             => '0248756841',
                'date_of_birth'     => '1999-08-07',
                'hire_date'         => '2024-03-26',
                'employment_status' => 'active',
                'job_title'         => 'EOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH080']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Prince Nyame
        $usersByCode['LPH081'] = User::firstOrCreate(
            ['email' => 'lph081@lmi-group.local'],
            [
                'name'     => 'Prince Nyame',
                'password' => Hash::make('0208969020'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH081'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH081'],
            [
                'first_name'        => 'Prince',
                'last_name'         => 'Nyame',
                'email'             => 'lph081@lmi-group.local',
                'phone'             => '0208969020',
                'date_of_birth'     => '1992-05-21',
                'hire_date'         => '2024-08-12',
                'employment_status' => 'active',
                'job_title'         => 'BOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH081']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Joseph Quayson
        $usersByCode['LPH082'] = User::firstOrCreate(
            ['email' => 'j.quayson@lmi-shamrock.com'],
            [
                'name'     => 'Joseph Quayson',
                'password' => Hash::make('0556365456'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH082'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH082'],
            [
                'first_name'        => 'Joseph',
                'last_name'         => 'Quayson',
                'email'             => 'j.quayson@lmi-shamrock.com',
                'phone'             => '0556365456',
                'date_of_birth'     => '1958-09-02',
                'hire_date'         => '2009-01-02',
                'employment_status' => 'active',
                'job_title'         => 'ROP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH082']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Felix Nyamedor
        $usersByCode['LPH083'] = User::firstOrCreate(
            ['email' => 'f.nyamedor@lmi-shamrock.com'],
            [
                'name'     => 'Felix Nyamedor',
                'password' => Hash::make('0246623761'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH083'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH083'],
            [
                'first_name'        => 'Felix',
                'last_name'         => 'Nyamedor',
                'email'             => 'f.nyamedor@lmi-shamrock.com',
                'phone'             => '0246623761',
                'date_of_birth'     => '1987-02-02',
                'hire_date'         => '2015-07-21',
                'employment_status' => 'active',
                'job_title'         => 'EOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH083']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Daniel Amenyo
        $usersByCode['LPH085'] = User::firstOrCreate(
            ['email' => 'lph085@lmi-group.local'],
            [
                'name'     => 'Daniel Amenyo',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH085'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH085'],
            [
                'first_name'        => 'Daniel',
                'last_name'         => 'Amenyo',
                'email'             => 'lph085@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '1990-01-28',
                'hire_date'         => '2023-09-04',
                'employment_status' => 'active',
                'job_title'         => 'MECH',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LPH085']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Emmanuel Mantey Quaye
        $usersByCode['LPH086'] = User::firstOrCreate(
            ['email' => 'e.quaye@lmi-logistics.com'],
            [
                'name'     => 'Emmanuel Mantey Quaye',
                'password' => Hash::make('0558151292'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH086'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH086'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Mantey Quaye',
                'email'             => 'e.quaye@lmi-logistics.com',
                'phone'             => '0558151292',
                'date_of_birth'     => '1993-06-18',
                'hire_date'         => '2021-09-01',
                'employment_status' => 'active',
                'job_title'         => 'PO',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['LPH086']->id,
                'department_id'     => $departments['PRO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Gideon Xose Betteh
        $usersByCode['LPH087'] = User::firstOrCreate(
            ['email' => 'lph087@lmi-group.local'],
            [
                'name'     => 'Gideon Xose Betteh',
                'password' => Hash::make('0242052329'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH087'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH087'],
            [
                'first_name'        => 'Gideon',
                'last_name'         => 'Xose Betteh',
                'email'             => 'lph087@lmi-group.local',
                'phone'             => '0242052329',
                'date_of_birth'     => '1984-11-10',
                'hire_date'         => '2020-08-05',
                'employment_status' => 'active',
                'job_title'         => 'VUL',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LPH087']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Godwin Gagodo
        $usersByCode['LPH088'] = User::firstOrCreate(
            ['email' => 'lph088@lmi-group.local'],
            [
                'name'     => 'Godwin Gagodo',
                'password' => Hash::make('0246567821'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH088'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH088'],
            [
                'first_name'        => 'Godwin',
                'last_name'         => 'Gagodo',
                'email'             => 'lph088@lmi-group.local',
                'phone'             => '0246567821',
                'date_of_birth'     => '1983-08-05',
                'hire_date'         => '2006-04-27',
                'employment_status' => 'active',
                'job_title'         => 'AU/M',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LPH088']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Robert Mishio
        $usersByCode['LPH089'] = User::firstOrCreate(
            ['email' => 'lph089@lmi-group.local'],
            [
                'name'     => 'Robert Mishio',
                'password' => Hash::make('0541436209'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH089'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH089'],
            [
                'first_name'        => 'Robert',
                'last_name'         => 'Mishio',
                'email'             => 'lph089@lmi-group.local',
                'phone'             => '0541436209',
                'date_of_birth'     => '1964-05-13',
                'hire_date'         => '2014-10-01',
                'employment_status' => 'active',
                'job_title'         => 'MECH',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LPH089']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Thomas Asare
        $usersByCode['LPH090'] = User::firstOrCreate(
            ['email' => 'lph090@lmi-group.local'],
            [
                'name'     => 'Thomas Asare',
                'password' => Hash::make('0243230873'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH090'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH090'],
            [
                'first_name'        => 'Thomas',
                'last_name'         => 'Asare',
                'email'             => 'lph090@lmi-group.local',
                'phone'             => '0243230873',
                'date_of_birth'     => '1973-05-15',
                'hire_date'         => '2022-02-01',
                'employment_status' => 'active',
                'job_title'         => 'AU/M',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['LPH090']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Francis Lamptey
        $usersByCode['LPH091'] = User::firstOrCreate(
            ['email' => 'lph091@lmi-group.local'],
            [
                'name'     => 'Francis Lamptey',
                'password' => Hash::make('0243631326'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH091'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH091'],
            [
                'first_name'        => 'Francis',
                'last_name'         => 'Lamptey',
                'email'             => 'lph091@lmi-group.local',
                'phone'             => '0243631326',
                'date_of_birth'     => '1983-04-24',
                'hire_date'         => '2024-07-01',
                'employment_status' => 'active',
                'job_title'         => 'HDM',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH091']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Adu Gyamfi
        $usersByCode['LPH092'] = User::firstOrCreate(
            ['email' => 'lph092@lmi-group.local'],
            [
                'name'     => 'Adu Gyamfi',
                'password' => Hash::make('0243882967'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH092'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH092'],
            [
                'first_name'        => 'Adu',
                'last_name'         => 'Gyamfi',
                'email'             => 'lph092@lmi-group.local',
                'phone'             => '0243882967',
                'date_of_birth'     => '1976-11-09',
                'hire_date'         => '2024-07-01',
                'employment_status' => 'active',
                'job_title'         => 'HDM',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH092']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Raphael Tetteh
        $usersByCode['LPH093'] = User::firstOrCreate(
            ['email' => 'lph093@lmi-group.local'],
            [
                'name'     => 'Raphael Tetteh',
                'password' => Hash::make('0240332756'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH093'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH093'],
            [
                'first_name'        => 'Raphael',
                'last_name'         => 'Tetteh',
                'email'             => 'lph093@lmi-group.local',
                'phone'             => '0240332756',
                'date_of_birth'     => '1984-12-14',
                'hire_date'         => '2025-01-10',
                'employment_status' => 'active',
                'job_title'         => 'EOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH093']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Gideon Fantevi
        $usersByCode['LPH094'] = User::firstOrCreate(
            ['email' => 'lph094@lmi-group.local'],
            [
                'name'     => 'Gideon Fantevi',
                'password' => Hash::make('0246088314'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH094'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH094'],
            [
                'first_name'        => 'Gideon',
                'last_name'         => 'Fantevi',
                'email'             => 'lph094@lmi-group.local',
                'phone'             => '0246088314',
                'date_of_birth'     => '1987-06-16',
                'hire_date'         => '2025-01-23',
                'employment_status' => 'active',
                'job_title'         => 'EOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH094']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Richmond Ayitey
        $usersByCode['LPH096'] = User::firstOrCreate(
            ['email' => 'lph096@lmi-group.local'],
            [
                'name'     => 'Richmond Ayitey',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH096'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH096'],
            [
                'first_name'        => 'Richmond',
                'last_name'         => 'Ayitey',
                'email'             => 'lph096@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '1996-03-26',
                'hire_date'         => '2025-10-06',
                'employment_status' => 'active',
                'job_title'         => 'EOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH096']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Eric Okyere
        $usersByCode['LPH097'] = User::firstOrCreate(
            ['email' => 'lph097@lmi-group.local'],
            [
                'name'     => 'Eric Okyere',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH097'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH097'],
            [
                'first_name'        => 'Eric',
                'last_name'         => 'Okyere',
                'email'             => 'lph097@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '2000-08-20',
                'hire_date'         => '2025-10-20',
                'employment_status' => 'active',
                'job_title'         => 'GOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH097']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Emmanuel Kwofie
        $usersByCode['LPH098'] = User::firstOrCreate(
            ['email' => 'lph098@lmi-group.local'],
            [
                'name'     => 'Emmanuel Kwofie',
                'password' => Hash::make('0550937848'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH098'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH098'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Kwofie',
                'email'             => 'lph098@lmi-group.local',
                'phone'             => '0550937848',
                'date_of_birth'     => '2001-09-21',
                'hire_date'         => '2025-10-27',
                'employment_status' => 'active',
                'job_title'         => 'TD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH098']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Isaac Kwabena Annan
        $usersByCode['LPH099'] = User::firstOrCreate(
            ['email' => 'lph099@lmi-group.local'],
            [
                'name'     => 'Isaac Kwabena Annan',
                'password' => Hash::make('0249038994'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH099'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH099'],
            [
                'first_name'        => 'Isaac',
                'last_name'         => 'Kwabena Annan',
                'email'             => 'lph099@lmi-group.local',
                'phone'             => '0249038994',
                'date_of_birth'     => '1996-04-30',
                'hire_date'         => '2025-11-17',
                'employment_status' => 'active',
                'job_title'         => 'TPTDR',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH099']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Alhassan Zakari
        $usersByCode['LPH100'] = User::firstOrCreate(
            ['email' => 'lph100@lmi-group.local'],
            [
                'name'     => 'Alhassan Zakari',
                'password' => Hash::make('0598130835'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH100'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH100'],
            [
                'first_name'        => 'Alhassan',
                'last_name'         => 'Zakari',
                'email'             => 'lph100@lmi-group.local',
                'phone'             => '0598130835',
                'date_of_birth'     => '2000-01-01',
                'hire_date'         => '2025-12-02',
                'employment_status' => 'active',
                'job_title'         => 'TPTDR',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH100']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Edmund Odartey Martin-Lawson
        $usersByCode['LPH102'] = User::firstOrCreate(
            ['email' => 'e.martin-lawson@lmi-shamrock.com'],
            [
                'name'     => 'Edmund Odartey Martin-Lawson',
                'password' => Hash::make('0202045139'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH102'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH102'],
            [
                'first_name'        => 'Edmund',
                'last_name'         => 'Odartey Martin-Lawson',
                'email'             => 'e.martin-lawson@lmi-shamrock.com',
                'phone'             => '0202045139',
                'date_of_birth'     => '1965-08-21',
                'hire_date'         => '2024-09-24',
                'employment_status' => 'active',
                'job_title'         => 'GM',
                'job_grade'         => '12',
                'user_id'           => $usersByCode['LPH102']->id,
                'department_id'     => $departments['GM__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Suley Adramani
        $usersByCode['LPH103'] = User::firstOrCreate(
            ['email' => 'lph103@lmi-group.local'],
            [
                'name'     => 'Suley Adramani',
                'password' => Hash::make('0593051580'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH103'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH103'],
            [
                'first_name'        => 'Suley',
                'last_name'         => 'Adramani',
                'email'             => 'lph103@lmi-group.local',
                'phone'             => '0593051580',
                'date_of_birth'     => '2000-01-01',
                'hire_date'         => '2025-12-01',
                'employment_status' => 'active',
                'job_title'         => 'EOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH103']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Nathan Ohini-Kofi
        $usersByCode['LPH104'] = User::firstOrCreate(
            ['email' => 'lph104@lmi-group.local'],
            [
                'name'     => 'Nathan Ohini-Kofi',
                'password' => Hash::make('0531848197'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH104'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH104'],
            [
                'first_name'        => 'Nathan',
                'last_name'         => 'Ohini-Kofi',
                'email'             => 'lph104@lmi-group.local',
                'phone'             => '0531848197',
                'date_of_birth'     => '1999-07-28',
                'hire_date'         => '2023-08-15',
                'employment_status' => 'active',
                'job_title'         => 'GOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH104']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Joshua Kofi Sampong
        $usersByCode['LPH105'] = User::firstOrCreate(
            ['email' => 'lph105@lmi-group.local'],
            [
                'name'     => 'Joshua Kofi Sampong',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['LPH105'] = Employee::firstOrCreate(
            ['employee_id' => 'LPH105'],
            [
                'first_name'        => 'Joshua',
                'last_name'         => 'Kofi Sampong',
                'email'             => 'lph105@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '1990-01-01',
                'hire_date'         => '2026-01-01',
                'employment_status' => 'active',
                'job_title'         => 'TD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['LPH105']->id,
                'department_id'     => $departments['FLO__LPP']->id,
                'company_id'        => $companies['LPP']->id,
                'subsidiary_id'     => $subsidiaries['LMI_LO']->id,
            ]
        );

        // Mr Forson Adomako
        $usersByCode['MBE006'] = User::firstOrCreate(
            ['email' => 'mbe006@lmi-group.local'],
            [
                'name'     => 'Forson Adomako',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE006'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE006'],
            [
                'first_name'        => 'Forson',
                'last_name'         => 'Adomako',
                'email'             => 'mbe006@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '1975-05-02',
                'hire_date'         => '2023-08-16',
                'employment_status' => 'active',
                'job_title'         => 'FB',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['MBE006']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Johnson Addo
        $usersByCode['MBE010'] = User::firstOrCreate(
            ['email' => 'mbe010@lmi-group.local'],
            [
                'name'     => 'Johnson Addo',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE010'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE010'],
            [
                'first_name'        => 'Johnson',
                'last_name'         => 'Addo',
                'email'             => 'mbe010@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '1973-07-21',
                'hire_date'         => '2023-09-04',
                'employment_status' => 'active',
                'job_title'         => 'WLD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE010']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Miss Sarah Poku
        $usersByCode['MBE014'] = User::firstOrCreate(
            ['email' => 's.poku@lmi-shamrock.com'],
            [
                'name'     => 'Miss Sarah Poku',
                'password' => Hash::make('0545971533'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE014'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE014'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Sarah Poku',
                'email'             => 's.poku@lmi-shamrock.com',
                'phone'             => '0545971533',
                'date_of_birth'     => '1999-10-10',
                'hire_date'         => '2023-12-11',
                'employment_status' => 'active',
                'job_title'         => 'MTM',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['MBE014']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Joseph Akwetey Tetteh
        $usersByCode['MBE023'] = User::firstOrCreate(
            ['email' => 'mbe023@lmi-group.local'],
            [
                'name'     => 'Joseph Akwetey Tetteh',
                'password' => Hash::make('0559956512'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE023'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE023'],
            [
                'first_name'        => 'Joseph',
                'last_name'         => 'Akwetey Tetteh',
                'email'             => 'mbe023@lmi-group.local',
                'phone'             => '0559956512',
                'date_of_birth'     => '1988-09-23',
                'hire_date'         => '2024-12-04',
                'employment_status' => 'active',
                'job_title'         => 'CNCTO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE023']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Nathaniel Sika Nartey Daitey
        $usersByCode['MBE026'] = User::firstOrCreate(
            ['email' => 'mbe026@lmi-group.local'],
            [
                'name'     => 'Nathaniel Sika Nartey Daitey',
                'password' => Hash::make('0245961124'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE026'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE026'],
            [
                'first_name'        => 'Nathaniel',
                'last_name'         => 'Sika Nartey Daitey',
                'email'             => 'mbe026@lmi-group.local',
                'phone'             => '0245961124',
                'date_of_birth'     => '1991-04-10',
                'hire_date'         => '2024-10-28',
                'employment_status' => 'active',
                'job_title'         => 'WLD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE026']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Edwin Lawerh Chaitey
        $usersByCode['MBE029'] = User::firstOrCreate(
            ['email' => 'mbe029@lmi-group.local'],
            [
                'name'     => 'Edwin Lawerh Chaitey',
                'password' => Hash::make('0551904649'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE029'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE029'],
            [
                'first_name'        => 'Edwin',
                'last_name'         => 'Lawerh Chaitey',
                'email'             => 'mbe029@lmi-group.local',
                'phone'             => '0551904649',
                'date_of_birth'     => '1999-07-26',
                'hire_date'         => '2024-10-28',
                'employment_status' => 'active',
                'job_title'         => 'MECH',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE029']->id,
                'department_id'     => $departments['MNT__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Daniel Kobina Abortta
        $usersByCode['MBE031'] = User::firstOrCreate(
            ['email' => 'd.abortta@lmi-shamrock.com'],
            [
                'name'     => 'Daniel Kobina Abortta',
                'password' => Hash::make('0543288083'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE031'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE031'],
            [
                'first_name'        => 'Daniel',
                'last_name'         => 'Kobina Abortta',
                'email'             => 'd.abortta@lmi-shamrock.com',
                'phone'             => '0543288083',
                'date_of_birth'     => '1993-10-20',
                'hire_date'         => '2025-01-10',
                'employment_status' => 'active',
                'job_title'         => 'JA',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['MBE031']->id,
                'department_id'     => $departments['FA__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Abraham Ofoe Sottie
        $usersByCode['MBE034'] = User::firstOrCreate(
            ['email' => 'mbe034@lmi-group.local'],
            [
                'name'     => 'Abraham Ofoe Sottie',
                'password' => Hash::make('0553964806'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE034'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE034'],
            [
                'first_name'        => 'Abraham',
                'last_name'         => 'Ofoe Sottie',
                'email'             => 'mbe034@lmi-group.local',
                'phone'             => '0553964806',
                'date_of_birth'     => '2000-08-30',
                'hire_date'         => '2025-01-01',
                'employment_status' => 'active',
                'job_title'         => 'SP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE034']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Joseph Tetteh Addico
        $usersByCode['MBE039'] = User::firstOrCreate(
            ['email' => 'mbe039@lmi-group.local'],
            [
                'name'     => 'Joseph Tetteh Addico',
                'password' => Hash::make('0245266002'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE039'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE039'],
            [
                'first_name'        => 'Joseph',
                'last_name'         => 'Tetteh Addico',
                'email'             => 'mbe039@lmi-group.local',
                'phone'             => '0245266002',
                'date_of_birth'     => '1989-06-26',
                'hire_date'         => '2025-01-09',
                'employment_status' => 'active',
                'job_title'         => 'PSMO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE039']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Michael Azila
        $usersByCode['MBE043'] = User::firstOrCreate(
            ['email' => 'mbe043@lmi-group.local'],
            [
                'name'     => 'Michael Azila',
                'password' => Hash::make('0544161788'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE043'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE043'],
            [
                'first_name'        => 'Michael',
                'last_name'         => 'Azila',
                'email'             => 'mbe043@lmi-group.local',
                'phone'             => '0544161788',
                'date_of_birth'     => '1995-02-14',
                'hire_date'         => '2024-12-30',
                'employment_status' => 'active',
                'job_title'         => 'FFB',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['MBE043']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Elliot Elewodzrom
        $usersByCode['MBE044'] = User::firstOrCreate(
            ['email' => 'mbe044@lmi-group.local'],
            [
                'name'     => 'Elliot Elewodzrom',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE044'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE044'],
            [
                'first_name'        => 'Elliot',
                'last_name'         => 'Elewodzrom',
                'email'             => 'mbe044@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '1984-06-10',
                'hire_date'         => '2024-11-01',
                'employment_status' => 'active',
                'job_title'         => 'FB',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['MBE044']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Charway Felix Tettey
        $usersByCode['MBE045'] = User::firstOrCreate(
            ['email' => 'mbe045@lmi-group.local'],
            [
                'name'     => 'Charway Felix Tettey',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE045'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE045'],
            [
                'first_name'        => 'Charway',
                'last_name'         => 'Felix Tettey',
                'email'             => 'mbe045@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '2001-07-25',
                'hire_date'         => '2025-01-24',
                'employment_status' => 'active',
                'job_title'         => 'SP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE045']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Samuel Elikem Yesutor Komla Adjei
        $usersByCode['MBE049'] = User::firstOrCreate(
            ['email' => 'mbe049@lmi-group.local'],
            [
                'name'     => 'Samuel Elikem Yesutor Komla Adjei',
                'password' => Hash::make('0591007530'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE049'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE049'],
            [
                'first_name'        => 'Samuel',
                'last_name'         => 'Elikem Yesutor Komla Adjei',
                'email'             => 'mbe049@lmi-group.local',
                'phone'             => '0591007530',
                'date_of_birth'     => '2001-12-25',
                'hire_date'         => '2025-04-29',
                'employment_status' => 'active',
                'job_title'         => 'WLD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE049']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Alex Akowuah
        $usersByCode['MBE051'] = User::firstOrCreate(
            ['email' => 'a.akowuah@lmi-shamrock.com'],
            [
                'name'     => 'Alex Akowuah',
                'password' => Hash::make('0247191235'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE051'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE051'],
            [
                'first_name'        => 'Alex',
                'last_name'         => 'Akowuah',
                'email'             => 'a.akowuah@lmi-shamrock.com',
                'phone'             => '0247191235',
                'date_of_birth'     => '1996-04-17',
                'hire_date'         => '2025-05-26',
                'employment_status' => 'active',
                'job_title'         => 'SO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['MBE051']->id,
                'department_id'     => $departments['FA__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Emmanuel Kofi Kamassah
        $usersByCode['MBE052'] = User::firstOrCreate(
            ['email' => 'e.kamassah@lmi-shamrock.com'],
            [
                'name'     => 'Emmanuel Kofi Kamassah',
                'password' => Hash::make('0598701644'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE052'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE052'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Kofi Kamassah',
                'email'             => 'e.kamassah@lmi-shamrock.com',
                'phone'             => '0598701644',
                'date_of_birth'     => '1980-12-19',
                'hire_date'         => '2025-06-04',
                'employment_status' => 'active',
                'job_title'         => 'PRDM',
                'job_grade'         => '11',
                'user_id'           => $usersByCode['MBE052']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr John Kweku Essien
        $usersByCode['MBE053'] = User::firstOrCreate(
            ['email' => 'mbe053@lmi-group.local'],
            [
                'name'     => 'John Kweku Essien',
                'password' => Hash::make('0548351747'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE053'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE053'],
            [
                'first_name'        => 'John',
                'last_name'         => 'Kweku Essien',
                'email'             => 'mbe053@lmi-group.local',
                'phone'             => '0548351747',
                'date_of_birth'     => '1970-06-11',
                'hire_date'         => '2025-06-02',
                'employment_status' => 'active',
                'job_title'         => 'FB',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['MBE053']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Noah Boateng
        $usersByCode['MBE055'] = User::firstOrCreate(
            ['email' => 'mbe055@lmi-group.local'],
            [
                'name'     => 'Noah Boateng',
                'password' => Hash::make('0557529918'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE055'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE055'],
            [
                'first_name'        => 'Noah',
                'last_name'         => 'Boateng',
                'email'             => 'mbe055@lmi-group.local',
                'phone'             => '0557529918',
                'date_of_birth'     => '1996-04-09',
                'hire_date'         => '2025-06-16',
                'employment_status' => 'active',
                'job_title'         => 'FB',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['MBE055']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Ms Evelyn Asare Kwatia
        $usersByCode['MBE056'] = User::firstOrCreate(
            ['email' => 'e.asare@lmi-shamrock.com'],
            [
                'name'     => 'Evelyn Asare Kwatia',
                'password' => Hash::make('0591096933'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE056'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE056'],
            [
                'first_name'        => 'Evelyn',
                'last_name'         => 'Asare Kwatia',
                'email'             => 'e.asare@lmi-shamrock.com',
                'phone'             => '0591096933',
                'date_of_birth'     => '1985-06-17',
                'hire_date'         => '2025-06-23',
                'employment_status' => 'active',
                'job_title'         => 'HRBP',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['MBE056']->id,
                'department_id'     => $departments['HR__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Francis Kwaku Amuzu
        $usersByCode['MBE057'] = User::firstOrCreate(
            ['email' => 'F.Amuzu@lmi-shamrock.com'],
            [
                'name'     => 'Francis Kwaku Amuzu',
                'password' => Hash::make('0273300414'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE057'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE057'],
            [
                'first_name'        => 'Francis',
                'last_name'         => 'Kwaku Amuzu',
                'email'             => 'F.Amuzu@lmi-shamrock.com',
                'phone'             => '0273300414',
                'date_of_birth'     => '1991-05-08',
                'hire_date'         => '2024-05-13',
                'employment_status' => 'active',
                'job_title'         => 'SS',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['MBE057']->id,
                'department_id'     => $departments['HS__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Leslie Nii Arday Ardayfio
        $usersByCode['MBE059'] = User::firstOrCreate(
            ['email' => 'mbe059@lmi-group.local'],
            [
                'name'     => 'Leslie Nii Arday Ardayfio',
                'password' => Hash::make('0501285461'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE059'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE059'],
            [
                'first_name'        => 'Leslie',
                'last_name'         => 'Nii Arday Ardayfio',
                'email'             => 'mbe059@lmi-group.local',
                'phone'             => '0501285461',
                'date_of_birth'     => '1995-01-28',
                'hire_date'         => '2025-08-11',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['MBE059']->id,
                'department_id'     => $departments['MNT__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Felix Selasie Kwame Kpodo
        $usersByCode['MBE060'] = User::firstOrCreate(
            ['email' => 'felixkpodo92@gmail.com'],
            [
                'name'     => 'Felix Selasie Kwame Kpodo',
                'password' => Hash::make('0244627428'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE060'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE060'],
            [
                'first_name'        => 'Felix',
                'last_name'         => 'Selasie Kwame Kpodo',
                'email'             => 'felixkpodo92@gmail.com',
                'phone'             => '0244627428',
                'date_of_birth'     => '2004-07-03',
                'hire_date'         => '2025-08-01',
                'employment_status' => 'active',
                'job_title'         => 'WLD',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['MBE060']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Seth Adom Mensah
        $usersByCode['MBE061'] = User::firstOrCreate(
            ['email' => 'sethm421@gmail.com'],
            [
                'name'     => 'Seth Adom Mensah',
                'password' => Hash::make('0599964713'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE061'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE061'],
            [
                'first_name'        => 'Seth',
                'last_name'         => 'Adom Mensah',
                'email'             => 'sethm421@gmail.com',
                'phone'             => '0599964713',
                'date_of_birth'     => '1999-10-31',
                'hire_date'         => '2025-08-25',
                'employment_status' => 'active',
                'job_title'         => 'GT-MO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['MBE061']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Emmanuel Abona Mensah
        $usersByCode['MBE063'] = User::firstOrCreate(
            ['email' => 'abonamensah@gmail.com'],
            [
                'name'     => 'Emmanuel Abona Mensah',
                'password' => Hash::make('0544130005'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE063'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE063'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Abona Mensah',
                'email'             => 'abonamensah@gmail.com',
                'phone'             => '0544130005',
                'date_of_birth'     => '1996-12-13',
                'hire_date'         => '2025-08-25',
                'employment_status' => 'active',
                'job_title'         => 'GT-MO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['MBE063']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Benjamin Nkum
        $usersByCode['MBE064'] = User::firstOrCreate(
            ['email' => 'b.nkum@lmi-shamrock.com'],
            [
                'name'     => 'Benjamin Nkum',
                'password' => Hash::make('0248652221'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE064'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE064'],
            [
                'first_name'        => 'Benjamin',
                'last_name'         => 'Nkum',
                'email'             => 'b.nkum@lmi-shamrock.com',
                'phone'             => '0248652221',
                'date_of_birth'     => '1989-05-18',
                'hire_date'         => '2025-09-01',
                'employment_status' => 'active',
                'job_title'         => 'PO',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['MBE064']->id,
                'department_id'     => $departments['PRO__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Samuel Kwaku Addo
        $usersByCode['MBE065'] = User::firstOrCreate(
            ['email' => 'sam159008@gmail.com'],
            [
                'name'     => 'Samuel Kwaku Addo',
                'password' => Hash::make('0558784326'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE065'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE065'],
            [
                'first_name'        => 'Samuel',
                'last_name'         => 'Kwaku Addo',
                'email'             => 'sam159008@gmail.com',
                'phone'             => '0558784326',
                'date_of_birth'     => '1990-08-15',
                'hire_date'         => '2025-09-01',
                'employment_status' => 'active',
                'job_title'         => 'STE',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['MBE065']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Isaac Akufful Gyan
        $usersByCode['MBE067'] = User::firstOrCreate(
            ['email' => 'i.gyan@lmi-shamrock.com'],
            [
                'name'     => 'Isaac Akufful Gyan',
                'password' => Hash::make('0558071797'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE067'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE067'],
            [
                'first_name'        => 'Isaac',
                'last_name'         => 'Akufful Gyan',
                'email'             => 'i.gyan@lmi-shamrock.com',
                'phone'             => '0558071797',
                'date_of_birth'     => '2000-05-26',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'CNCOT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['MBE067']->id,
                'department_id'     => $departments['PRD&O__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Ms Priscilla Mamley Teye
        $usersByCode['MBE068'] = User::firstOrCreate(
            ['email' => 'mbe068@lmi-group.local'],
            [
                'name'     => 'Priscilla Mamley Teye',
                'password' => Hash::make('0241434339'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE068'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE068'],
            [
                'first_name'        => 'Priscilla',
                'last_name'         => 'Mamley Teye',
                'email'             => 'mbe068@lmi-group.local',
                'phone'             => '0241434339',
                'date_of_birth'     => '2002-05-22',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'FOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE068']->id,
                'department_id'     => $departments['PRD&O__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr David Tetteh Kwablah
        $usersByCode['MBE069'] = User::firstOrCreate(
            ['email' => 'mbe069@lmi-group.local'],
            [
                'name'     => 'David Tetteh Kwablah',
                'password' => Hash::make('0546241177'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE069'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE069'],
            [
                'first_name'        => 'David',
                'last_name'         => 'Tetteh Kwablah',
                'email'             => 'mbe069@lmi-group.local',
                'phone'             => '0546241177',
                'date_of_birth'     => '1993-02-22',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'SHO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE069']->id,
                'department_id'     => $departments['PRD&O__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Ms Agnes Anakwara
        $usersByCode['MBE070'] = User::firstOrCreate(
            ['email' => 'mbe070@lmi-group.local'],
            [
                'name'     => 'Agnes Anakwara',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE070'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE070'],
            [
                'first_name'        => 'Agnes',
                'last_name'         => 'Anakwara',
                'email'             => 'mbe070@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '2004-10-24',
                'hire_date'         => '2025-04-26',
                'employment_status' => 'active',
                'job_title'         => 'WLD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE070']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Nana Kojo Amoh
        $usersByCode['MBE071'] = User::firstOrCreate(
            ['email' => 'mbe071@lmi-group.local'],
            [
                'name'     => 'Nana Kojo Amoh',
                'password' => Hash::make('0547832120'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE071'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE071'],
            [
                'first_name'        => 'Nana',
                'last_name'         => 'Kojo Amoh',
                'email'             => 'mbe071@lmi-group.local',
                'phone'             => '0547832120',
                'date_of_birth'     => '2006-05-01',
                'hire_date'         => '2026-02-01',
                'employment_status' => 'active',
                'job_title'         => 'WLD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE071']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Simon Kofi Agudey
        $usersByCode['MBE072'] = User::firstOrCreate(
            ['email' => 'mbe072@lmi-group.local'],
            [
                'name'     => 'Simon Kofi Agudey',
                'password' => Hash::make('0598443091'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE072'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE072'],
            [
                'first_name'        => 'Simon',
                'last_name'         => 'Kofi Agudey',
                'email'             => 'mbe072@lmi-group.local',
                'phone'             => '0598443091',
                'date_of_birth'     => '2000-03-28',
                'hire_date'         => '2026-02-01',
                'employment_status' => 'active',
                'job_title'         => 'WLD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE072']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Md Harisuzzzaman
        $usersByCode['MBE073'] = User::firstOrCreate(
            ['email' => 'm.harisuzzaman@lmi-shamrock.com'],
            [
                'name'     => 'Md Harisuzzzaman',
                'password' => Hash::make('00801710350636'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE073'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE073'],
            [
                'first_name'        => 'Md',
                'last_name'         => 'Harisuzzzaman',
                'email'             => 'm.harisuzzaman@lmi-shamrock.com',
                'phone'             => '00801710350636',
                'date_of_birth'     => '1985-09-24',
                'hire_date'         => '2026-02-16',
                'employment_status' => 'active',
                'job_title'         => 'PRDM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['MBE073']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Patrick Akpalu
        $usersByCode['MBE074'] = User::firstOrCreate(
            ['email' => 'mbe074@lmi-group.local'],
            [
                'name'     => 'Patrick Akpalu',
                'password' => Hash::make('0240782210'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE074'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE074'],
            [
                'first_name'        => 'Patrick',
                'last_name'         => 'Akpalu',
                'email'             => 'mbe074@lmi-group.local',
                'phone'             => '0240782210',
                'date_of_birth'     => '2000-01-09',
                'hire_date'         => '2026-02-16',
                'employment_status' => 'active',
                'job_title'         => 'WLD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['MBE074']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Enoch Nganigme Aho
        $usersByCode['MBE075'] = User::firstOrCreate(
            ['email' => 'e.aho@lmi-shamrock.com'],
            [
                'name'     => 'Enoch Nganigme Aho',
                'password' => Hash::make('0243386024'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE075'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE075'],
            [
                'first_name'        => 'Enoch',
                'last_name'         => 'Nganigme Aho',
                'email'             => 'e.aho@lmi-shamrock.com',
                'phone'             => '0243386024',
                'date_of_birth'     => '1998-10-17',
                'hire_date'         => '2026-03-16',
                'employment_status' => 'active',
                'job_title'         => 'MT_OO',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['MBE075']->id,
                'department_id'     => $departments['GM__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Abdul Nafui
        $usersByCode['PMH001'] = User::firstOrCreate(
            ['email' => 'a.nafui@murphyhomesghana.com'],
            [
                'name'     => 'Abdul Nafui',
                'password' => Hash::make('0550000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['PMH001'] = Employee::firstOrCreate(
            ['employee_id' => 'PMH001'],
            [
                'first_name'        => 'Abdul',
                'last_name'         => 'Nafui',
                'email'             => 'a.nafui@murphyhomesghana.com',
                'phone'             => '0550000000',
                'date_of_birth'     => '1978-09-12',
                'hire_date'         => '2016-06-16',
                'employment_status' => 'active',
                'job_title'         => 'SG',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['PMH001']->id,
                'department_id'     => $departments['OPE__PMH']->id,
                'company_id'        => $companies['PMH']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HM']->id,
            ]
        );

        // Mr Moro Alidu
        $usersByCode['PMH002'] = User::firstOrCreate(
            ['email' => 'm.alidu@murphyhomesghana.com'],
            [
                'name'     => 'Moro Alidu',
                'password' => Hash::make('0244000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['PMH002'] = Employee::firstOrCreate(
            ['employee_id' => 'PMH002'],
            [
                'first_name'        => 'Moro',
                'last_name'         => 'Alidu',
                'email'             => 'm.alidu@murphyhomesghana.com',
                'phone'             => '0244000000',
                'date_of_birth'     => '1980-03-06',
                'hire_date'         => '2016-02-16',
                'employment_status' => 'active',
                'job_title'         => 'SG',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['PMH002']->id,
                'department_id'     => $departments['OPE__PMH']->id,
                'company_id'        => $companies['PMH']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HM']->id,
            ]
        );

        // Mr Adam Ahmed
        $usersByCode['PMH003'] = User::firstOrCreate(
            ['email' => 'a.ahmed@murphyhomesghana.com'],
            [
                'name'     => 'Adam Ahmed',
                'password' => Hash::make('0240083254'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['PMH003'] = Employee::firstOrCreate(
            ['employee_id' => 'PMH003'],
            [
                'first_name'        => 'Adam',
                'last_name'         => 'Ahmed',
                'email'             => 'a.ahmed@murphyhomesghana.com',
                'phone'             => '0240083254',
                'date_of_birth'     => '1978-12-08',
                'hire_date'         => '2016-03-06',
                'employment_status' => 'active',
                'job_title'         => 'SG',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['PMH003']->id,
                'department_id'     => $departments['OPE__PMH']->id,
                'company_id'        => $companies['PMH']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HM']->id,
            ]
        );

        // Mr Kofi Adabor Ofori-Amanfo
        $usersByCode['PMH004'] = User::firstOrCreate(
            ['email' => 'k.ofori-amanfo@lmi-homes.com'],
            [
                'name'     => 'Kofi Adabor Ofori-Amanfo',
                'password' => Hash::make('0266467932'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['PMH004'] = Employee::firstOrCreate(
            ['employee_id' => 'PMH004'],
            [
                'first_name'        => 'Kofi',
                'last_name'         => 'Adabor Ofori-Amanfo',
                'email'             => 'k.ofori-amanfo@lmi-homes.com',
                'phone'             => '0266467932',
                'date_of_birth'     => '1992-03-06',
                'hire_date'         => '2022-10-03',
                'employment_status' => 'active',
                'job_title'         => 'MD',
                'job_grade'         => '14',
                'user_id'           => $usersByCode['PMH004']->id,
                'department_id'     => $departments['GM__LH']->id,
                'company_id'        => $companies['LH']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HM']->id,
            ]
        );

        // Miss Nana Aba Nyamekye Acquah
        $usersByCode['PMH006'] = User::firstOrCreate(
            ['email' => 'n.nyamekye@lmi-homes.com'],
            [
                'name'     => 'Miss Nana Aba Nyamekye Acquah',
                'password' => Hash::make('0531006638'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['PMH006'] = Employee::firstOrCreate(
            ['employee_id' => 'PMH006'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Nana Aba Nyamekye Acquah',
                'email'             => 'n.nyamekye@lmi-homes.com',
                'phone'             => '0531006638',
                'date_of_birth'     => '1999-03-04',
                'hire_date'         => '2023-01-01',
                'employment_status' => 'active',
                'job_title'         => 'SNRAC',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['PMH006']->id,
                'department_id'     => $departments['FA__LH']->id,
                'company_id'        => $companies['LH']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HM']->id,
            ]
        );

        // Mr Yaw Ntakyi Obeng
        $usersByCode['PMH007'] = User::firstOrCreate(
            ['email' => 'y.obeng@lmi-homes.com'],
            [
                'name'     => 'Yaw Ntakyi Obeng',
                'password' => Hash::make('0247928708'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['PMH007'] = Employee::firstOrCreate(
            ['employee_id' => 'PMH007'],
            [
                'first_name'        => 'Yaw',
                'last_name'         => 'Ntakyi Obeng',
                'email'             => 'y.obeng@lmi-homes.com',
                'phone'             => '0247928708',
                'date_of_birth'     => '1992-05-14',
                'hire_date'         => '2024-12-16',
                'employment_status' => 'active',
                'job_title'         => 'STC',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['PMH007']->id,
                'department_id'     => $departments['OPE__LH']->id,
                'company_id'        => $companies['LH']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HM']->id,
            ]
        );

        // Mr Benjamin Narh Lartey
        $usersByCode['PMH008'] = User::firstOrCreate(
            ['email' => 'b.lartey@lmi-homes.com'],
            [
                'name'     => 'Benjamin Narh Lartey',
                'password' => Hash::make('0542733565'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['PMH008'] = Employee::firstOrCreate(
            ['employee_id' => 'PMH008'],
            [
                'first_name'        => 'Benjamin',
                'last_name'         => 'Narh Lartey',
                'email'             => 'b.lartey@lmi-homes.com',
                'phone'             => '0542733565',
                'date_of_birth'     => '1997-01-03',
                'hire_date'         => '2025-01-27',
                'employment_status' => 'active',
                'job_title'         => 'QSYR',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['PMH008']->id,
                'department_id'     => $departments['SUR__LH']->id,
                'company_id'        => $companies['LH']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HM']->id,
            ]
        );

        // Miss Deborah Ama Dansoa Gyamfi
        $usersByCode['PMH009'] = User::firstOrCreate(
            ['email' => 'd.gyamfi@lmi-homes.com'],
            [
                'name'     => 'Miss Deborah Ama Dansoa Gyamfi',
                'password' => Hash::make('0559322760'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['PMH009'] = Employee::firstOrCreate(
            ['employee_id' => 'PMH009'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Deborah Ama Dansoa Gyamfi',
                'email'             => 'd.gyamfi@lmi-homes.com',
                'phone'             => '0559322760',
                'date_of_birth'     => '2001-09-08',
                'hire_date'         => '2025-01-30',
                'employment_status' => 'active',
                'job_title'         => 'FD/AO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['PMH009']->id,
                'department_id'     => $departments['ADM__LH']->id,
                'company_id'        => $companies['LH']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HM']->id,
            ]
        );

        // Mr Stephen Yaw Amoako
        $usersByCode['PMH010'] = User::firstOrCreate(
            ['email' => 's.amoako@lmi-homes.com'],
            [
                'name'     => 'Stephen Yaw Amoako',
                'password' => Hash::make('0541458364'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['PMH010'] = Employee::firstOrCreate(
            ['employee_id' => 'PMH010'],
            [
                'first_name'        => 'Stephen',
                'last_name'         => 'Yaw Amoako',
                'email'             => 's.amoako@lmi-homes.com',
                'phone'             => '0541458364',
                'date_of_birth'     => '1990-11-29',
                'hire_date'         => '2025-03-12',
                'employment_status' => 'active',
                'job_title'         => 'LS',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['PMH010']->id,
                'department_id'     => $departments['SUR__LH']->id,
                'company_id'        => $companies['LH']->id,
                'subsidiary_id'     => $subsidiaries['LMI_HM']->id,
            ]
        );

        // Mr Samuel Kofi Kyei-Boateng
        $usersByCode['SFI002'] = User::firstOrCreate(
            ['email' => 's.kyei-boateng@lmi-utilities.com'],
            [
                'name'     => 'Samuel Kofi Kyei-Boateng',
                'password' => Hash::make('0243382139'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SFI002'] = Employee::firstOrCreate(
            ['employee_id' => 'SFI002'],
            [
                'first_name'        => 'Samuel',
                'last_name'         => 'Kofi Kyei-Boateng',
                'email'             => 's.kyei-boateng@lmi-utilities.com',
                'phone'             => '0243382139',
                'date_of_birth'     => '1984-11-09',
                'hire_date'         => '2022-03-01',
                'employment_status' => 'active',
                'job_title'         => 'PMGR',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['SFI002']->id,
                'department_id'     => $departments['EO__SFI']->id,
                'company_id'        => $companies['SFI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Andrews Arthur
        $usersByCode['SFI003'] = User::firstOrCreate(
            ['email' => 'a.arthur@lmi-utilities.com'],
            [
                'name'     => 'Andrews Arthur',
                'password' => Hash::make('0547395911'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SFI003'] = Employee::firstOrCreate(
            ['employee_id' => 'SFI003'],
            [
                'first_name'        => 'Andrews',
                'last_name'         => 'Arthur',
                'email'             => 'a.arthur@lmi-utilities.com',
                'phone'             => '0547395911',
                'date_of_birth'     => '1999-07-28',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'AEE',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['SFI003']->id,
                'department_id'     => $departments['EO__SFI']->id,
                'company_id'        => $companies['SFI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Miss Deborah Afia Boakye
        $usersByCode['SFI004'] = User::firstOrCreate(
            ['email' => 'd.boakye@lmi-utilities.com'],
            [
                'name'     => 'Miss Deborah Afia Boakye',
                'password' => Hash::make('0509499799'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SFI004'] = Employee::firstOrCreate(
            ['employee_id' => 'SFI004'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Deborah Afia Boakye',
                'email'             => 'd.boakye@lmi-utilities.com',
                'phone'             => '0509499799',
                'date_of_birth'     => '2002-08-30',
                'hire_date'         => '2025-09-01',
                'employment_status' => 'active',
                'job_title'         => 'ACE',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['SFI004']->id,
                'department_id'     => $departments['EO__SFI']->id,
                'company_id'        => $companies['SFI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Miss Portia Nbelingwise Afetey
        $usersByCode['SFI005'] = User::firstOrCreate(
            ['email' => 'p.afetey@lmi-utilities.com'],
            [
                'name'     => 'Miss Portia Nbelingwise Afetey',
                'password' => Hash::make('0203873465'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SFI005'] = Employee::firstOrCreate(
            ['employee_id' => 'SFI005'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Portia Nbelingwise Afetey',
                'email'             => 'p.afetey@lmi-utilities.com',
                'phone'             => '0203873465',
                'date_of_birth'     => '2000-12-18',
                'hire_date'         => '2025-09-01',
                'employment_status' => 'active',
                'job_title'         => 'AEE',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['SFI005']->id,
                'department_id'     => $departments['EO__SFI']->id,
                'company_id'        => $companies['SFI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Miss Stephanie Adjei
        $usersByCode['SFI006'] = User::firstOrCreate(
            ['email' => 's.adjei@lmi-utilities.com'],
            [
                'name'     => 'Miss Stephanie Adjei',
                'password' => Hash::make('0542715202'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SFI006'] = Employee::firstOrCreate(
            ['employee_id' => 'SFI006'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Stephanie Adjei',
                'email'             => 's.adjei@lmi-utilities.com',
                'phone'             => '0542715202',
                'date_of_birth'     => '1999-02-03',
                'hire_date'         => '2025-09-29',
                'employment_status' => 'active',
                'job_title'         => 'ACE',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['SFI006']->id,
                'department_id'     => $departments['EO__SFI']->id,
                'company_id'        => $companies['SFI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Wisdom Tamakloe
        $usersByCode['SFI007'] = User::firstOrCreate(
            ['email' => 'w.tamakloe@lmi-utilities.com'],
            [
                'name'     => 'Wisdom Tamakloe',
                'password' => Hash::make('0246702494'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SFI007'] = Employee::firstOrCreate(
            ['employee_id' => 'SFI007'],
            [
                'first_name'        => 'Wisdom',
                'last_name'         => 'Tamakloe',
                'email'             => 'w.tamakloe@lmi-utilities.com',
                'phone'             => '0246702494',
                'date_of_birth'     => '1989-08-08',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'PEE',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['SFI007']->id,
                'department_id'     => $departments['EO__SFI']->id,
                'company_id'        => $companies['SFI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Bismack Opuku-Asamoah
        $usersByCode['SFI008'] = User::firstOrCreate(
            ['email' => 'b.asamoah@lmi-utilities.com'],
            [
                'name'     => 'Bismack Opuku-Asamoah',
                'password' => Hash::make('0544808924'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SFI008'] = Employee::firstOrCreate(
            ['employee_id' => 'SFI008'],
            [
                'first_name'        => 'Bismack',
                'last_name'         => 'Opuku-Asamoah',
                'email'             => 'b.asamoah@lmi-utilities.com',
                'phone'             => '0544808924',
                'date_of_birth'     => '1990-12-26',
                'hire_date'         => '2026-03-01',
                'employment_status' => 'active',
                'job_title'         => 'EHSO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SFI008']->id,
                'department_id'     => $departments['HS__SFI']->id,
                'company_id'        => $companies['SFI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Dave Dodzi Kwame Hatsu
        $usersByCode['SFI009'] = User::firstOrCreate(
            ['email' => 'd.hatsu@lmi-utilities.com'],
            [
                'name'     => 'Dave Dodzi Kwame Hatsu',
                'password' => Hash::make('0249995953'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SFI009'] = Employee::firstOrCreate(
            ['employee_id' => 'SFI009'],
            [
                'first_name'        => 'Dave',
                'last_name'         => 'Dodzi Kwame Hatsu',
                'email'             => 'd.hatsu@lmi-utilities.com',
                'phone'             => '0249995953',
                'date_of_birth'     => '1993-04-03',
                'hire_date'         => '2026-03-01',
                'employment_status' => 'active',
                'job_title'         => 'PCE',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['SFI009']->id,
                'department_id'     => $departments['EO__SFI']->id,
                'company_id'        => $companies['SFI']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Stephen Essien
        $usersByCode['SHC001'] = User::firstOrCreate(
            ['email' => 's.essien@lmi-shamrock.com'],
            [
                'name'     => 'Stephen Essien',
                'password' => Hash::make('0548212477'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC001'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC001'],
            [
                'first_name'        => 'Stephen',
                'last_name'         => 'Essien',
                'email'             => 's.essien@lmi-shamrock.com',
                'phone'             => '0548212477',
                'date_of_birth'     => '1990-04-15',
                'hire_date'         => '2013-05-13',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC001']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Emmanuel Kwayisi
        $usersByCode['SHC002'] = User::firstOrCreate(
            ['email' => 'e.kwayisi@lmi-shamrock.com'],
            [
                'name'     => 'Emmanuel Kwayisi',
                'password' => Hash::make('0551150305'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC002'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC002'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Kwayisi',
                'email'             => 'e.kwayisi@lmi-shamrock.com',
                'phone'             => '0551150305',
                'date_of_birth'     => '1994-07-30',
                'hire_date'         => '2017-08-05',
                'employment_status' => 'active',
                'job_title'         => 'PBS',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC002']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Manasseh Tetteh
        $usersByCode['SHC003'] = User::firstOrCreate(
            ['email' => 'm.tetteh@lmi-shamrock.com'],
            [
                'name'     => 'Manasseh Tetteh',
                'password' => Hash::make('0554962226'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC003'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC003'],
            [
                'first_name'        => 'Manasseh',
                'last_name'         => 'Tetteh',
                'email'             => 'm.tetteh@lmi-shamrock.com',
                'phone'             => '0554962226',
                'date_of_birth'     => '1987-09-05',
                'hire_date'         => '2017-06-10',
                'employment_status' => 'active',
                'job_title'         => 'PAS',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC003']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Emmanuel Affum
        $usersByCode['SHC008'] = User::firstOrCreate(
            ['email' => 'e.affum@lmi-shamrock.com'],
            [
                'name'     => 'Emmanuel Affum',
                'password' => Hash::make('0249101933'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC008'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC008'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Affum',
                'email'             => 'e.affum@lmi-shamrock.com',
                'phone'             => '0249101933',
                'date_of_birth'     => '1971-12-10',
                'hire_date'         => '2009-02-14',
                'employment_status' => 'active',
                'job_title'         => 'MACH_O',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SHC008']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr David Adelah
        $usersByCode['SHC023'] = User::firstOrCreate(
            ['email' => 'shc023@lmi-group.local'],
            [
                'name'     => 'David Adelah',
                'password' => Hash::make('0248600734'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC023'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC023'],
            [
                'first_name'        => 'David',
                'last_name'         => 'Adelah',
                'email'             => 'shc023@lmi-group.local',
                'phone'             => '0248600734',
                'date_of_birth'     => '1987-09-27',
                'hire_date'         => '2021-02-11',
                'employment_status' => 'active',
                'job_title'         => 'CMDRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC023']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Ebenezer Kweku Barko
        $usersByCode['SHC028'] = User::firstOrCreate(
            ['email' => 'shc028@lmi-group.local'],
            [
                'name'     => 'Ebenezer Kweku Barko',
                'password' => Hash::make('0548531626'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC028'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC028'],
            [
                'first_name'        => 'Ebenezer',
                'last_name'         => 'Kweku Barko',
                'email'             => 'shc028@lmi-group.local',
                'phone'             => '0548531626',
                'date_of_birth'     => '1978-10-10',
                'hire_date'         => '2020-11-16',
                'employment_status' => 'active',
                'job_title'         => 'BDRV',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['SHC028']->id,
                'department_id'     => $departments['ADM__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Saviour Kwablah Nartey
        $usersByCode['SHC034'] = User::firstOrCreate(
            ['email' => 's.nartey@lmi-shamrock.com'],
            [
                'name'     => 'Saviour Kwablah Nartey',
                'password' => Hash::make('0241500178'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC034'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC034'],
            [
                'first_name'        => 'Saviour',
                'last_name'         => 'Kwablah Nartey',
                'email'             => 's.nartey@lmi-shamrock.com',
                'phone'             => '0241500178',
                'date_of_birth'     => '1995-08-22',
                'hire_date'         => '2021-04-20',
                'employment_status' => 'active',
                'job_title'         => 'ET',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHC034']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Ishmael Tetteh Terkper
        $usersByCode['SHC068'] = User::firstOrCreate(
            ['email' => 'i.terkper@lmi-shamrock.com'],
            [
                'name'     => 'Ishmael Tetteh Terkper',
                'password' => Hash::make('0541757100'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC068'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC068'],
            [
                'first_name'        => 'Ishmael',
                'last_name'         => 'Tetteh Terkper',
                'email'             => 'i.terkper@lmi-shamrock.com',
                'phone'             => '0541757100',
                'date_of_birth'     => '1994-02-01',
                'hire_date'         => '2024-04-10',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHC068']->id,
                'department_id'     => $departments['FA__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Selorm Tuleasi
        $usersByCode['SHC069'] = User::firstOrCreate(
            ['email' => 'shc069@lmi-group.local'],
            [
                'name'     => 'Selorm Tuleasi',
                'password' => Hash::make('00000000'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC069'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC069'],
            [
                'first_name'        => 'Selorm',
                'last_name'         => 'Tuleasi',
                'email'             => 'shc069@lmi-group.local',
                'phone'             => null,
                'date_of_birth'     => '1992-04-02',
                'hire_date'         => '2024-04-01',
                'employment_status' => 'active',
                'job_title'         => 'DRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC069']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Felix Appiah
        $usersByCode['SHC070'] = User::firstOrCreate(
            ['email' => 'shc070@lmi-group.local'],
            [
                'name'     => 'Felix Appiah',
                'password' => Hash::make('0539496024'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC070'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC070'],
            [
                'first_name'        => 'Felix',
                'last_name'         => 'Appiah',
                'email'             => 'shc070@lmi-group.local',
                'phone'             => '0539496024',
                'date_of_birth'     => '1986-01-13',
                'hire_date'         => '2024-05-01',
                'employment_status' => 'active',
                'job_title'         => 'FOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC070']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Emmanuel Awuku
        $usersByCode['SHC093'] = User::firstOrCreate(
            ['email' => 'e.awuku@lmi-shamrock.com'],
            [
                'name'     => 'Emmanuel Awuku',
                'password' => Hash::make('0546602520'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC093'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC093'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Awuku',
                'email'             => 'e.awuku@lmi-shamrock.com',
                'phone'             => '0546602520',
                'date_of_birth'     => '1990-09-24',
                'hire_date'         => '2024-06-10',
                'employment_status' => 'active',
                'job_title'         => 'PRDM-PC',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['SHC093']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Adee Michael Kings
        $usersByCode['SHC096'] = User::firstOrCreate(
            ['email' => 'shc096@lmi-group.local'],
            [
                'name'     => 'Adee Michael Kings',
                'password' => Hash::make('0544287774'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC096'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC096'],
            [
                'first_name'        => 'Adee',
                'last_name'         => 'Michael Kings',
                'email'             => 'shc096@lmi-group.local',
                'phone'             => '0544287774',
                'date_of_birth'     => '1983-08-29',
                'hire_date'         => '2024-07-10',
                'employment_status' => 'active',
                'job_title'         => 'TMD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC096']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Issah Seidu
        $usersByCode['SHC098'] = User::firstOrCreate(
            ['email' => 'shc098@lmi-group.local'],
            [
                'name'     => 'Issah Seidu',
                'password' => Hash::make('0548183190'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC098'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC098'],
            [
                'first_name'        => 'Issah',
                'last_name'         => 'Seidu',
                'email'             => 'shc098@lmi-group.local',
                'phone'             => '0548183190',
                'date_of_birth'     => '1990-10-10',
                'hire_date'         => '2024-07-19',
                'employment_status' => 'active',
                'job_title'         => 'HDM',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC098']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Kojo Aduhene Jnr
        $usersByCode['SHC102'] = User::firstOrCreate(
            ['email' => 'kojadu@lmi-shamrock.com'],
            [
                'name'     => 'Kojo Aduhene Jnr',
                'password' => Hash::make('0559298680'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC102'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC102'],
            [
                'first_name'        => 'Kojo',
                'last_name'         => 'Aduhene Jnr',
                'email'             => 'kojadu@lmi-shamrock.com',
                'phone'             => '0559298680',
                'date_of_birth'     => '2000-12-18',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'GMLSG',
                'job_grade'         => '12',
                'user_id'           => $usersByCode['SHC102']->id,
                'department_id'     => $departments['GM__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Ernest Nyame
        $usersByCode['SHC103'] = User::firstOrCreate(
            ['email' => 'e.nyame@lmi-shamrock.com'],
            [
                'name'     => 'Ernest Nyame',
                'password' => Hash::make('0243877486'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC103'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC103'],
            [
                'first_name'        => 'Ernest',
                'last_name'         => 'Nyame',
                'email'             => 'e.nyame@lmi-shamrock.com',
                'phone'             => '0243877486',
                'date_of_birth'     => '1985-05-13',
                'hire_date'         => '2020-08-17',
                'employment_status' => 'active',
                'job_title'         => 'GMATCQ',
                'job_grade'         => '12',
                'user_id'           => $usersByCode['SHC103']->id,
                'department_id'     => $departments['GM__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Emmanuel Nana Mensah
        $usersByCode['SHC105'] = User::firstOrCreate(
            ['email' => 'e.mensah@lmi-shamrock.com'],
            [
                'name'     => 'Emmanuel Nana Mensah',
                'password' => Hash::make('0555919928'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC105'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC105'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Nana Mensah',
                'email'             => 'e.mensah@lmi-shamrock.com',
                'phone'             => '0555919928',
                'date_of_birth'     => '1993-07-06',
                'hire_date'         => '2025-01-06',
                'employment_status' => 'active',
                'job_title'         => 'PRDM-PM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['SHC105']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Daniel Appiah-Korang
        $usersByCode['SHC106'] = User::firstOrCreate(
            ['email' => 'd.appiah-korang@lmi-shamrock.com'],
            [
                'name'     => 'Daniel Appiah-Korang',
                'password' => Hash::make('0544885522'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC106'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC106'],
            [
                'first_name'        => 'Daniel',
                'last_name'         => 'Appiah-Korang',
                'email'             => 'd.appiah-korang@lmi-shamrock.com',
                'phone'             => '0544885522',
                'date_of_birth'     => '1993-08-01',
                'hire_date'         => '2025-01-08',
                'employment_status' => 'active',
                'job_title'         => 'ADMO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHC106']->id,
                'department_id'     => $departments['ADM__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Daniel Kwadwo Ahiakpor
        $usersByCode['SHC107'] = User::firstOrCreate(
            ['email' => 'd.ahiakpor@lmi-shamrock.com'],
            [
                'name'     => 'Daniel Kwadwo Ahiakpor',
                'password' => Hash::make('0247817674'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC107'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC107'],
            [
                'first_name'        => 'Daniel',
                'last_name'         => 'Kwadwo Ahiakpor',
                'email'             => 'd.ahiakpor@lmi-shamrock.com',
                'phone'             => '0247817674',
                'date_of_birth'     => '1996-08-05',
                'hire_date'         => '2023-05-02',
                'employment_status' => 'active',
                'job_title'         => 'HRBP',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SHC107']->id,
                'department_id'     => $departments['HR__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Senyefia Aditi
        $usersByCode['SHC111'] = User::firstOrCreate(
            ['email' => 'shc111@lmi-group.local'],
            [
                'name'     => 'Senyefia Aditi',
                'password' => Hash::make('0242781077'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC111'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC111'],
            [
                'first_name'        => 'Senyefia',
                'last_name'         => 'Aditi',
                'email'             => 'shc111@lmi-group.local',
                'phone'             => '0242781077',
                'date_of_birth'     => '1998-02-28',
                'hire_date'         => '2025-02-14',
                'employment_status' => 'active',
                'job_title'         => 'WLO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC111']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mrs Sena Diku
        $usersByCode['SHC113'] = User::firstOrCreate(
            ['email' => 'shc113@lmi-group.local'],
            [
                'name'     => 'Sena Diku',
                'password' => Hash::make('0544001252'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC113'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC113'],
            [
                'first_name'        => 'Sena',
                'last_name'         => 'Diku',
                'email'             => 'shc113@lmi-group.local',
                'phone'             => '0544001252',
                'date_of_birth'     => '1990-09-10',
                'hire_date'         => '2021-12-01',
                'employment_status' => 'active',
                'job_title'         => 'CL',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SHC113']->id,
                'department_id'     => $departments['ADM__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Nathaniel Klutsey
        $usersByCode['SHC114'] = User::firstOrCreate(
            ['email' => 'shc114@lmi-group.local'],
            [
                'name'     => 'Nathaniel Klutsey',
                'password' => Hash::make('0555730015'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC114'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC114'],
            [
                'first_name'        => 'Nathaniel',
                'last_name'         => 'Klutsey',
                'email'             => 'shc114@lmi-group.local',
                'phone'             => '0555730015',
                'date_of_birth'     => '1991-07-07',
                'hire_date'         => '2025-04-07',
                'employment_status' => 'active',
                'job_title'         => 'BPOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC114']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Derrick Agbodzah
        $usersByCode['SHC117'] = User::firstOrCreate(
            ['email' => 'shc117@lmi-group.local'],
            [
                'name'     => 'Derrick Agbodzah',
                'password' => Hash::make('0256671079'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC117'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC117'],
            [
                'first_name'        => 'Derrick',
                'last_name'         => 'Agbodzah',
                'email'             => 'shc117@lmi-group.local',
                'phone'             => '0256671079',
                'date_of_birth'     => '2002-02-22',
                'hire_date'         => '2025-04-02',
                'employment_status' => 'active',
                'job_title'         => 'TPO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC117']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Edward Otoo
        $usersByCode['SHC118'] = User::firstOrCreate(
            ['email' => 'shc118@lmi-group.local'],
            [
                'name'     => 'Edward Otoo',
                'password' => Hash::make('0531763708'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC118'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC118'],
            [
                'first_name'        => 'Edward',
                'last_name'         => 'Otoo',
                'email'             => 'shc118@lmi-group.local',
                'phone'             => '0531763708',
                'date_of_birth'     => '2003-07-16',
                'hire_date'         => '2025-04-02',
                'employment_status' => 'active',
                'job_title'         => 'TPO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC118']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Gabriel Tuka
        $usersByCode['SHC119'] = User::firstOrCreate(
            ['email' => 'shc119@lmi-group.local'],
            [
                'name'     => 'Gabriel Tuka',
                'password' => Hash::make('0542069686'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC119'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC119'],
            [
                'first_name'        => 'Gabriel',
                'last_name'         => 'Tuka',
                'email'             => 'shc119@lmi-group.local',
                'phone'             => '0542069686',
                'date_of_birth'     => '1998-10-23',
                'hire_date'         => '2025-07-01',
                'employment_status' => 'active',
                'job_title'         => 'FOP',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC119']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Henry Odum
        $usersByCode['SHC120'] = User::firstOrCreate(
            ['email' => 'h.odum@lmi-shamrock.com'],
            [
                'name'     => 'Henry Odum',
                'password' => Hash::make('0553560009'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC120'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC120'],
            [
                'first_name'        => 'Henry',
                'last_name'         => 'Odum',
                'email'             => 'h.odum@lmi-shamrock.com',
                'phone'             => '0553560009',
                'date_of_birth'     => '1995-04-15',
                'hire_date'         => '2022-05-01',
                'employment_status' => 'active',
                'job_title'         => 'FABP',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['SHC120']->id,
                'department_id'     => $departments['FA__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Stephen Appenteng Zotorvie
        $usersByCode['SHC122'] = User::firstOrCreate(
            ['email' => 'stephenzotorvie63@gmail.com'],
            [
                'name'     => 'Stephen Appenteng Zotorvie',
                'password' => Hash::make('0542471279'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC122'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC122'],
            [
                'first_name'        => 'Stephen',
                'last_name'         => 'Appenteng Zotorvie',
                'email'             => 'stephenzotorvie63@gmail.com',
                'phone'             => '0542471279',
                'date_of_birth'     => '1992-08-25',
                'hire_date'         => '2025-08-01',
                'employment_status' => 'active',
                'job_title'         => 'PLO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC122']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Abudu Kanboli
        $usersByCode['SHC123'] = User::firstOrCreate(
            ['email' => 'shc123@lmi-group.local'],
            [
                'name'     => 'Abudu Kanboli',
                'password' => Hash::make('0540493510'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC123'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC123'],
            [
                'first_name'        => 'Abudu',
                'last_name'         => 'Kanboli',
                'email'             => 'shc123@lmi-group.local',
                'phone'             => '0540493510',
                'date_of_birth'     => '1990-09-27',
                'hire_date'         => '2025-01-15',
                'employment_status' => 'active',
                'job_title'         => 'ELE',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC123']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Boaz Jumpah
        $usersByCode['SHC124'] = User::firstOrCreate(
            ['email' => 'B.Jumpah@lmi-shamrock.com'],
            [
                'name'     => 'Boaz Jumpah',
                'password' => Hash::make('0244554530'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC124'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC124'],
            [
                'first_name'        => 'Boaz',
                'last_name'         => 'Jumpah',
                'email'             => 'B.Jumpah@lmi-shamrock.com',
                'phone'             => '0244554530',
                'date_of_birth'     => '2002-09-04',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'PRDA',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHC124']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Charles Owoahene Junior
        $usersByCode['SHC125'] = User::firstOrCreate(
            ['email' => 'c.owoahene@lmi-shamrock.com'],
            [
                'name'     => 'Charles Owoahene Junior',
                'password' => Hash::make('0594003517'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC125'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC125'],
            [
                'first_name'        => 'Charles',
                'last_name'         => 'Owoahene Junior',
                'email'             => 'c.owoahene@lmi-shamrock.com',
                'phone'             => '0594003517',
                'date_of_birth'     => '2001-11-29',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'SAO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHC125']->id,
                'department_id'     => $departments['BD__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr  Justmark Barton-Odro
        $usersByCode['SHC126'] = User::firstOrCreate(
            ['email' => 'j.barton-odro@lmi-shamrock.com'],
            [
                'name'     => 'Justmark Barton-Odro',
                'password' => Hash::make('0531533797'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC126'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC126'],
            [
                'first_name'        => 'Justmark',
                'last_name'         => 'Barton-Odro',
                'email'             => 'j.barton-odro@lmi-shamrock.com',
                'phone'             => '0531533797',
                'date_of_birth'     => '2002-06-26',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHC126']->id,
                'department_id'     => $departments['FA__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Peter Abel
        $usersByCode['SHC128'] = User::firstOrCreate(
            ['email' => 'a.peter@lmi-shamrock.com'],
            [
                'name'     => 'Peter Abel',
                'password' => Hash::make('0558827579'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC128'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC128'],
            [
                'first_name'        => 'Peter',
                'last_name'         => 'Abel',
                'email'             => 'a.peter@lmi-shamrock.com',
                'phone'             => '0558827579',
                'date_of_birth'     => '2000-06-11',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'QCA',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHC128']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Sampson Lumuh Osei
        $usersByCode['SHC129'] = User::firstOrCreate(
            ['email' => 's.osei@lmi-shamrock.com'],
            [
                'name'     => 'Sampson Lumuh Osei',
                'password' => Hash::make('0501925516'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC129'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC129'],
            [
                'first_name'        => 'Sampson',
                'last_name'         => 'Lumuh Osei',
                'email'             => 's.osei@lmi-shamrock.com',
                'phone'             => '0501925516',
                'date_of_birth'     => '2001-10-26',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'SO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHC129']->id,
                'department_id'     => $departments['FA__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Eliasu Tindana Salifu
        $usersByCode['SHC130'] = User::firstOrCreate(
            ['email' => 's.tindana@lmi-shamrock.com'],
            [
                'name'     => 'Eliasu Tindana Salifu',
                'password' => Hash::make('054663970'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC130'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC130'],
            [
                'first_name'        => 'Eliasu',
                'last_name'         => 'Tindana Salifu',
                'email'             => 's.tindana@lmi-shamrock.com',
                'phone'             => '054663970',
                'date_of_birth'     => '1997-03-22',
                'hire_date'         => '2025-02-24',
                'employment_status' => 'active',
                'job_title'         => 'POA',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHC130']->id,
                'department_id'     => $departments['PRO__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Famous Mantey
        $usersByCode['SHC132'] = User::firstOrCreate(
            ['email' => 'famousmantey8@gmail.com'],
            [
                'name'     => 'Famous Mantey',
                'password' => Hash::make('0552385820'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC132'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC132'],
            [
                'first_name'        => 'Famous',
                'last_name'         => 'Mantey',
                'email'             => 'famousmantey8@gmail.com',
                'phone'             => '0552385820',
                'date_of_birth'     => '1999-03-13',
                'hire_date'         => '2025-11-17',
                'employment_status' => 'active',
                'job_title'         => 'TMTD',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHC132']->id,
                'department_id'     => $departments['ADM__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mrs Bernice Doku
        $usersByCode['SHC133'] = User::firstOrCreate(
            ['email' => 'b.doku@lmi-shamrock.com'],
            [
                'name'     => 'Bernice Doku',
                'password' => Hash::make('0244517096'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC133'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC133'],
            [
                'first_name'        => 'Bernice',
                'last_name'         => 'Doku',
                'email'             => 'b.doku@lmi-shamrock.com',
                'phone'             => '0244517096',
                'date_of_birth'     => '1985-10-10',
                'hire_date'         => '2026-02-02',
                'employment_status' => 'active',
                'job_title'         => 'BDO',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['SHC133']->id,
                'department_id'     => $departments['BD__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Francis Kwame Nkrumah Aduhene
        $usersByCode['SHC134'] = User::firstOrCreate(
            ['email' => 'f.aduhene@lmi-shamrock.com'],
            [
                'name'     => 'Francis Kwame Nkrumah Aduhene',
                'password' => Hash::make('0509134634'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHC134'] = Employee::firstOrCreate(
            ['employee_id' => 'SHC134'],
            [
                'first_name'        => 'Francis',
                'last_name'         => 'Kwame Nkrumah Aduhene',
                'email'             => 'f.aduhene@lmi-shamrock.com',
                'phone'             => '0509134634',
                'date_of_birth'     => '1958-08-14',
                'hire_date'         => '2026-02-02',
                'employment_status' => 'active',
                'job_title'         => 'E/OM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['SHC134']->id,
                'department_id'     => $departments['PRD&O__ATQC']->id,
                'company_id'        => $companies['ATQC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Anas Saibu
        $usersByCode['SHJ001'] = User::firstOrCreate(
            ['email' => 'a.shaibu@lmi-shamrock.com'],
            [
                'name'     => 'Anas Saibu',
                'password' => Hash::make('0244474844'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ001'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ001'],
            [
                'first_name'        => 'Anas',
                'last_name'         => 'Saibu',
                'email'             => 'a.shaibu@lmi-shamrock.com',
                'phone'             => '0244474844',
                'date_of_birth'     => '1980-09-26',
                'hire_date'         => '2004-08-22',
                'employment_status' => 'active',
                'job_title'         => 'SYR',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['SHJ001']->id,
                'department_id'     => $departments['SUR__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Anthony Aduhene
        $usersByCode['SHJ002'] = User::firstOrCreate(
            ['email' => 'a.aduhene@lmi-shamrock.com'],
            [
                'name'     => 'Anthony Aduhene',
                'password' => Hash::make('0203023995'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ002'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ002'],
            [
                'first_name'        => 'Anthony',
                'last_name'         => 'Aduhene',
                'email'             => 'a.aduhene@lmi-shamrock.com',
                'phone'             => '0203023995',
                'date_of_birth'     => '1973-07-02',
                'hire_date'         => '2008-04-01',
                'employment_status' => 'active',
                'job_title'         => 'PJCTC',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['SHJ002']->id,
                'department_id'     => $departments['P&O__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr John Osei
        $usersByCode['SHJ003'] = User::firstOrCreate(
            ['email' => 'j.osei@lmi-shamrock.com'],
            [
                'name'     => 'John Osei',
                'password' => Hash::make('0552842700'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ003'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ003'],
            [
                'first_name'        => 'John',
                'last_name'         => 'Osei',
                'email'             => 'j.osei@lmi-shamrock.com',
                'phone'             => '0552842700',
                'date_of_birth'     => '1969-04-17',
                'hire_date'         => '2009-06-01',
                'employment_status' => 'active',
                'job_title'         => 'SSUPVR',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['SHJ003']->id,
                'department_id'     => $departments['P&O__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Emmanuel Attah Duffour
        $usersByCode['SHJ022'] = User::firstOrCreate(
            ['email' => 'e.duffour@lmi-shamrock.com'],
            [
                'name'     => 'Emmanuel Attah Duffour',
                'password' => Hash::make('0247234782'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ022'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ022'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Attah Duffour',
                'email'             => 'e.duffour@lmi-shamrock.com',
                'phone'             => '0247234782',
                'date_of_birth'     => '1992-07-28',
                'hire_date'         => '2022-09-12',
                'employment_status' => 'active',
                'job_title'         => 'GE',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['SHJ022']->id,
                'department_id'     => $departments['SUR__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Derrick Mishio
        $usersByCode['SHJ029'] = User::firstOrCreate(
            ['email' => 'd.mishio@shamrockghana.com'],
            [
                'name'     => 'Derrick Mishio',
                'password' => Hash::make('0205858306'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ029'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ029'],
            [
                'first_name'        => 'Derrick',
                'last_name'         => 'Mishio',
                'email'             => 'd.mishio@shamrockghana.com',
                'phone'             => '0205858306',
                'date_of_birth'     => '1995-08-20',
                'hire_date'         => '2023-02-01',
                'employment_status' => 'active',
                'job_title'         => 'ASS',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHJ029']->id,
                'department_id'     => $departments['P&O__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Kwabena Adomako Opoku
        $usersByCode['SHJ043'] = User::firstOrCreate(
            ['email' => 'k.opoku@lmi-shamrock.com'],
            [
                'name'     => 'Kwabena Adomako Opoku',
                'password' => Hash::make('0554431224'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ043'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ043'],
            [
                'first_name'        => 'Kwabena',
                'last_name'         => 'Adomako Opoku',
                'email'             => 'k.opoku@lmi-shamrock.com',
                'phone'             => '0554431224',
                'date_of_birth'     => '1997-09-23',
                'hire_date'         => '2023-11-20',
                'employment_status' => 'active',
                'job_title'         => 'GE',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SHJ043']->id,
                'department_id'     => $departments['SUR__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Miss Josephine Osei-Manu
        $usersByCode['SHJ049'] = User::firstOrCreate(
            ['email' => 'j.osei-manu@lmi-shamrock.com'],
            [
                'name'     => 'Miss Josephine Osei-Manu',
                'password' => Hash::make('0501208707'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ049'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ049'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Josephine Osei-Manu',
                'email'             => 'j.osei-manu@lmi-shamrock.com',
                'phone'             => '0501208707',
                'date_of_birth'     => '1996-02-09',
                'hire_date'         => '2024-05-21',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHJ049']->id,
                'department_id'     => $departments['FA__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Cosmos Kwadzo Awadzi
        $usersByCode['SHJ051'] = User::firstOrCreate(
            ['email' => 'c.awadzi@lmi-ghana.com'],
            [
                'name'     => 'Cosmos Kwadzo Awadzi',
                'password' => Hash::make('0243578196'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ051'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ051'],
            [
                'first_name'        => 'Cosmos',
                'last_name'         => 'Kwadzo Awadzi',
                'email'             => 'c.awadzi@lmi-ghana.com',
                'phone'             => '0243578196',
                'date_of_birth'     => '1976-03-06',
                'hire_date'         => '2019-05-16',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHJ051']->id,
                'department_id'     => $departments['FA__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Bernard Eyram Potakey
        $usersByCode['SHJ060'] = User::firstOrCreate(
            ['email' => 'b.potakey@lmi-shamrock.com'],
            [
                'name'     => 'Bernard Eyram Potakey',
                'password' => Hash::make('0241736395'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ060'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ060'],
            [
                'first_name'        => 'Bernard',
                'last_name'         => 'Eyram Potakey',
                'email'             => 'b.potakey@lmi-shamrock.com',
                'phone'             => '0241736395',
                'date_of_birth'     => '1994-01-25',
                'hire_date'         => '2024-09-02',
                'employment_status' => 'active',
                'job_title'         => 'GE',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SHJ060']->id,
                'department_id'     => $departments['P&O__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Osei Kwaku Frimpong
        $usersByCode['SHJ063'] = User::firstOrCreate(
            ['email' => 'kw.frimpong@lmi-shamrock.com'],
            [
                'name'     => 'Osei Kwaku Frimpong',
                'password' => Hash::make('0271842509'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ063'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ063'],
            [
                'first_name'        => 'Osei',
                'last_name'         => 'Kwaku Frimpong',
                'email'             => 'kw.frimpong@lmi-shamrock.com',
                'phone'             => '0271842509',
                'date_of_birth'     => '1984-09-05',
                'hire_date'         => '2024-09-02',
                'employment_status' => 'active',
                'job_title'         => 'SO',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['SHJ063']->id,
                'department_id'     => $departments['FA__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Patrick Bempah Karikari
        $usersByCode['SHJ064'] = User::firstOrCreate(
            ['email' => 'shj064@lmi-group.local'],
            [
                'name'     => 'Patrick Bempah Karikari',
                'password' => Hash::make('0242810683'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ064'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ064'],
            [
                'first_name'        => 'Patrick',
                'last_name'         => 'Bempah Karikari',
                'email'             => 'shj064@lmi-group.local',
                'phone'             => '0242810683',
                'date_of_birth'     => '1979-12-17',
                'hire_date'         => '2024-09-02',
                'employment_status' => 'active',
                'job_title'         => 'FM',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['SHJ064']->id,
                'department_id'     => $departments['P&O__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Akwasi Bekoe
        $usersByCode['SHJ067'] = User::firstOrCreate(
            ['email' => 'a.bekoe@lmi-shamrock.com'],
            [
                'name'     => 'Akwasi Bekoe',
                'password' => Hash::make('0241117966'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ067'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ067'],
            [
                'first_name'        => 'Akwasi',
                'last_name'         => 'Bekoe',
                'email'             => 'a.bekoe@lmi-shamrock.com',
                'phone'             => '0241117966',
                'date_of_birth'     => '1990-12-02',
                'hire_date'         => '2021-02-11',
                'employment_status' => 'active',
                'job_title'         => 'ACCT',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SHJ067']->id,
                'department_id'     => $departments['FA__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Ms Beatrice Yeboaa
        $usersByCode['SHJ070'] = User::firstOrCreate(
            ['email' => 'b.yeboaa@lmi-shamrock.com'],
            [
                'name'     => 'Beatrice Yeboaa',
                'password' => Hash::make('0243736833'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ070'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ070'],
            [
                'first_name'        => 'Beatrice',
                'last_name'         => 'Yeboaa',
                'email'             => 'b.yeboaa@lmi-shamrock.com',
                'phone'             => '0243736833',
                'date_of_birth'     => '1986-11-14',
                'hire_date'         => '2012-02-06',
                'employment_status' => 'active',
                'job_title'         => 'HHR/A',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['SHJ070']->id,
                'department_id'     => $departments['HR__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Tijani Abdallah
        $usersByCode['SHJ075'] = User::firstOrCreate(
            ['email' => 't.abdallah@lmi-shamrock.com'],
            [
                'name'     => 'Tijani Abdallah',
                'password' => Hash::make('0244952292'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ075'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ075'],
            [
                'first_name'        => 'Tijani',
                'last_name'         => 'Abdallah',
                'email'             => 't.abdallah@lmi-shamrock.com',
                'phone'             => '0244952292',
                'date_of_birth'     => '1977-10-06',
                'hire_date'         => '2015-03-20',
                'employment_status' => 'active',
                'job_title'         => 'PDRV',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SHJ075']->id,
                'department_id'     => $departments['ADM__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Elinam Okai
        $usersByCode['SHJ077'] = User::firstOrCreate(
            ['email' => 'e.okai@lmi-shamrock.com'],
            [
                'name'     => 'Elinam Okai',
                'password' => Hash::make('0556876394'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ077'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ077'],
            [
                'first_name'        => 'Elinam',
                'last_name'         => 'Okai',
                'email'             => 'e.okai@lmi-shamrock.com',
                'phone'             => '0556876394',
                'date_of_birth'     => '1999-09-07',
                'hire_date'         => '2025-01-20',
                'employment_status' => 'active',
                'job_title'         => 'ASS',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHJ077']->id,
                'department_id'     => $departments['P&O__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Frederick Adzigbli
        $usersByCode['SHJ079'] = User::firstOrCreate(
            ['email' => 'f.adzigbli@lmi-shamrock.com'],
            [
                'name'     => 'Frederick Adzigbli',
                'password' => Hash::make('0550432573'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ079'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ079'],
            [
                'first_name'        => 'Frederick',
                'last_name'         => 'Adzigbli',
                'email'             => 'f.adzigbli@lmi-shamrock.com',
                'phone'             => '0550432573',
                'date_of_birth'     => '2000-05-01',
                'hire_date'         => '2025-05-21',
                'employment_status' => 'active',
                'job_title'         => 'QSYRA',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHJ079']->id,
                'department_id'     => $departments['QS__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Jerry Maxwell Yirenkyi
        $usersByCode['SHJ081'] = User::firstOrCreate(
            ['email' => 'm.yirenkyi@lmi-shamrock.com'],
            [
                'name'     => 'Jerry Maxwell Yirenkyi',
                'password' => Hash::make('0249387760'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ081'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ081'],
            [
                'first_name'        => 'Jerry',
                'last_name'         => 'Maxwell Yirenkyi',
                'email'             => 'm.yirenkyi@lmi-shamrock.com',
                'phone'             => '0249387760',
                'date_of_birth'     => '1986-04-25',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'SSUPVR',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['SHJ081']->id,
                'department_id'     => $departments['P&O__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Victor Agbenafa Kofi Gordon
        $usersByCode['SHJ082'] = User::firstOrCreate(
            ['email' => 'v.agbenafa@lmi-shamrock.com'],
            [
                'name'     => 'Victor Agbenafa Kofi Gordon',
                'password' => Hash::make('0544788786'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ082'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ082'],
            [
                'first_name'        => 'Victor',
                'last_name'         => 'Agbenafa Kofi Gordon',
                'email'             => 'v.agbenafa@lmi-shamrock.com',
                'phone'             => '0544788786',
                'date_of_birth'     => '2001-08-24',
                'hire_date'         => '2025-10-01',
                'employment_status' => 'active',
                'job_title'         => 'QSYRA',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHJ082']->id,
                'department_id'     => $departments['QS__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Prince Otto
        $usersByCode['SHJ085'] = User::firstOrCreate(
            ['email' => 'p.otto@lmi-shamrock.com'],
            [
                'name'     => 'Prince Otto',
                'password' => Hash::make('0201150096'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ085'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ085'],
            [
                'first_name'        => 'Prince',
                'last_name'         => 'Otto',
                'email'             => 'p.otto@lmi-shamrock.com',
                'phone'             => '0201150096',
                'date_of_birth'     => '1999-10-16',
                'hire_date'         => '2025-11-03',
                'employment_status' => 'active',
                'job_title'         => 'PO',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['SHJ085']->id,
                'department_id'     => $departments['PRO__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Gordon Amoquandoh
        $usersByCode['SHJ086'] = User::firstOrCreate(
            ['email' => 'g.amoquandoh@lmi-shamrock.com'],
            [
                'name'     => 'Gordon Amoquandoh',
                'password' => Hash::make('0244287191'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ086'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ086'],
            [
                'first_name'        => 'Gordon',
                'last_name'         => 'Amoquandoh',
                'email'             => 'g.amoquandoh@lmi-shamrock.com',
                'phone'             => '0244287191',
                'date_of_birth'     => '1993-03-25',
                'hire_date'         => '2025-10-27',
                'employment_status' => 'active',
                'job_title'         => 'SO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHJ086']->id,
                'department_id'     => $departments['FA__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Richard Kwabla Tengey
        $usersByCode['SHJ088'] = User::firstOrCreate(
            ['email' => 'tengeyr80@gmail.com'],
            [
                'name'     => 'Richard Kwabla Tengey',
                'password' => Hash::make('0539831351'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ088'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ088'],
            [
                'first_name'        => 'Richard',
                'last_name'         => 'Kwabla Tengey',
                'email'             => 'tengeyr80@gmail.com',
                'phone'             => '0539831351',
                'date_of_birth'     => '1987-04-26',
                'hire_date'         => '2026-01-02',
                'employment_status' => 'active',
                'job_title'         => 'DRV',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SHJ088']->id,
                'department_id'     => $departments['ADM__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Ms Jemima Bernice Abochie
        $usersByCode['SHJ089'] = User::firstOrCreate(
            ['email' => 'j.abochie@lmi-shamrock.com'],
            [
                'name'     => 'Jemima Bernice Abochie',
                'password' => Hash::make('0501133425'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ089'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ089'],
            [
                'first_name'        => 'Jemima',
                'last_name'         => 'Bernice Abochie',
                'email'             => 'j.abochie@lmi-shamrock.com',
                'phone'             => '0501133425',
                'date_of_birth'     => '1992-10-23',
                'hire_date'         => '2026-02-18',
                'employment_status' => 'active',
                'job_title'         => 'OADM',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHJ089']->id,
                'department_id'     => $departments['ADM__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Philip Agyekum Antwi
        $usersByCode['SHJ090'] = User::firstOrCreate(
            ['email' => 'p.antwi@lmi-shamrock.com'],
            [
                'name'     => 'Philip Agyekum Antwi',
                'password' => Hash::make('0551053547'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ090'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ090'],
            [
                'first_name'        => 'Philip',
                'last_name'         => 'Agyekum Antwi',
                'email'             => 'p.antwi@lmi-shamrock.com',
                'phone'             => '0551053547',
                'date_of_birth'     => '1985-11-01',
                'hire_date'         => '2026-03-02',
                'employment_status' => 'active',
                'job_title'         => 'CM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['SHJ090']->id,
                'department_id'     => $departments['P&O__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Robert Victor Akwei Allotey
        $usersByCode['SHJ091'] = User::firstOrCreate(
            ['email' => 'r.allotey@lmi-shamrock.com'],
            [
                'name'     => 'Robert Victor Akwei Allotey',
                'password' => Hash::make('0244611217'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHJ091'] = Employee::firstOrCreate(
            ['employee_id' => 'SHJ091'],
            [
                'first_name'        => 'Robert',
                'last_name'         => 'Victor Akwei Allotey',
                'email'             => 'r.allotey@lmi-shamrock.com',
                'phone'             => '0244611217',
                'date_of_birth'     => '2001-08-07',
                'hire_date'         => '2026-03-02',
                'employment_status' => 'active',
                'job_title'         => 'JS',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SHJ091']->id,
                'department_id'     => $departments['QS__JMC']->id,
                'company_id'        => $companies['JMC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Simon Afriyie Owusu
        $usersByCode['SHL006'] = User::firstOrCreate(
            ['email' => 'shl006@lmi-group.local'],
            [
                'name'     => 'Simon Afriyie Owusu',
                'password' => Hash::make('0246343469'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHL006'] = Employee::firstOrCreate(
            ['employee_id' => 'SHL006'],
            [
                'first_name'        => 'Simon',
                'last_name'         => 'Afriyie Owusu',
                'email'             => 'shl006@lmi-group.local',
                'phone'             => '0246343469',
                'date_of_birth'     => '1953-03-23',
                'hire_date'         => '2001-01-01',
                'employment_status' => 'active',
                'job_title'         => 'CF',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SHL006']->id,
                'department_id'     => $departments['OPE__LIMEX']->id,
                'company_id'        => $companies['LIMEX']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Mr Engra Yen
        $usersByCode['SHL008'] = User::firstOrCreate(
            ['email' => 'shl008@lmi-group.local'],
            [
                'name'     => 'Engra Yen',
                'password' => Hash::make('0552259923'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SHL008'] = Employee::firstOrCreate(
            ['employee_id' => 'SHL008'],
            [
                'first_name'        => 'Engra',
                'last_name'         => 'Yen',
                'email'             => 'shl008@lmi-group.local',
                'phone'             => '0552259923',
                'date_of_birth'     => '1975-05-15',
                'hire_date'         => '2025-07-16',
                'employment_status' => 'active',
                'job_title'         => 'CS',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SHL008']->id,
                'department_id'     => $departments['OPE__LIMEX']->id,
                'company_id'        => $companies['LIMEX']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // Ms Helena Krah
        $usersByCode['SUD001'] = User::firstOrCreate(
            ['email' => 'h.krah@lmi-digitalgh.com'],
            [
                'name'     => 'Helena Krah',
                'password' => Hash::make('0248159285'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUD001'] = Employee::firstOrCreate(
            ['employee_id' => 'SUD001'],
            [
                'first_name'        => 'Helena',
                'last_name'         => 'Krah',
                'email'             => 'h.krah@lmi-digitalgh.com',
                'phone'             => '0248159285',
                'date_of_birth'     => '1987-08-18',
                'hire_date'         => '2017-06-01',
                'employment_status' => 'active',
                'job_title'         => 'AGFINBP',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUD001']->id,
                'department_id'     => $departments['FA__DTL']->id,
                'company_id'        => $companies['DTL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr Evans Abaadza
        $usersByCode['SUD002'] = User::firstOrCreate(
            ['email' => 'e.abaadza@lmi-digitalgh.com'],
            [
                'name'     => 'Evans Abaadza',
                'password' => Hash::make('0241574183'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUD002'] = Employee::firstOrCreate(
            ['employee_id' => 'SUD002'],
            [
                'first_name'        => 'Evans',
                'last_name'         => 'Abaadza',
                'email'             => 'e.abaadza@lmi-digitalgh.com',
                'phone'             => '0241574183',
                'date_of_birth'     => '1979-04-13',
                'hire_date'         => '2017-06-14',
                'employment_status' => 'active',
                'job_title'         => 'NM',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SUD002']->id,
                'department_id'     => $departments['EO__DTL']->id,
                'company_id'        => $companies['DTL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr George Senyo
        $usersByCode['SUD004'] = User::firstOrCreate(
            ['email' => 'g.offei@lmi-digitalgh.com'],
            [
                'name'     => 'George Senyo',
                'password' => Hash::make('0209083091'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUD004'] = Employee::firstOrCreate(
            ['employee_id' => 'SUD004'],
            [
                'first_name'        => 'George',
                'last_name'         => 'Senyo',
                'email'             => 'g.offei@lmi-digitalgh.com',
                'phone'             => '0209083091',
                'date_of_birth'     => '1992-10-09',
                'hire_date'         => '2019-08-05',
                'employment_status' => 'active',
                'job_title'         => 'ANE',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUD004']->id,
                'department_id'     => $departments['EO__DTL']->id,
                'company_id'        => $companies['DTL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr Stephen Tabiri Yamoah
        $usersByCode['SUD006'] = User::firstOrCreate(
            ['email' => 'S.Yamoah@lmi-digitalgh.com'],
            [
                'name'     => 'Stephen Tabiri Yamoah',
                'password' => Hash::make('0201543669'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUD006'] = Employee::firstOrCreate(
            ['employee_id' => 'SUD006'],
            [
                'first_name'        => 'Stephen',
                'last_name'         => 'Tabiri Yamoah',
                'email'             => 'S.Yamoah@lmi-digitalgh.com',
                'phone'             => '0201543669',
                'date_of_birth'     => '1990-11-07',
                'hire_date'         => '2024-05-06',
                'employment_status' => 'active',
                'job_title'         => 'ANE',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUD006']->id,
                'department_id'     => $departments['EO__DTL']->id,
                'company_id'        => $companies['DTL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr Evans Asare
        $usersByCode['SUD010'] = User::firstOrCreate(
            ['email' => 'e.asare@lmi-digitalgh.com'],
            [
                'name'     => 'Evans Asare',
                'password' => Hash::make('0509364421'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUD010'] = Employee::firstOrCreate(
            ['employee_id' => 'SUD010'],
            [
                'first_name'        => 'Evans',
                'last_name'         => 'Asare',
                'email'             => 'e.asare@lmi-digitalgh.com',
                'phone'             => '0509364421',
                'date_of_birth'     => '1999-11-06',
                'hire_date'         => '2025-10-13',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUD010']->id,
                'department_id'     => $departments['FA__DTL']->id,
                'company_id'        => $companies['DTL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_DG']->id,
            ]
        );

        // Mr Peter Aning
        $usersByCode['SUE001'] = User::firstOrCreate(
            ['email' => 'p.anning@lmi-utilities.com'],
            [
                'name'     => 'Peter Aning',
                'password' => Hash::make('0244086018'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE001'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE001'],
            [
                'first_name'        => 'Peter',
                'last_name'         => 'Aning',
                'email'             => 'p.anning@lmi-utilities.com',
                'phone'             => '0244086018',
                'date_of_birth'     => '1965-09-10',
                'hire_date'         => '2003-01-01',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUE001']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Agbesi Wodokpui
        $usersByCode['SUE002'] = User::firstOrCreate(
            ['email' => 'a.wodokpui@lmi-utilities.com'],
            [
                'name'     => 'Agbesi Wodokpui',
                'password' => Hash::make('0246588975'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE002'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE002'],
            [
                'first_name'        => 'Agbesi',
                'last_name'         => 'Wodokpui',
                'email'             => 'a.wodokpui@lmi-utilities.com',
                'phone'             => '0246588975',
                'date_of_birth'     => '1982-03-07',
                'hire_date'         => '2007-01-05',
                'employment_status' => 'active',
                'job_title'         => 'AENGR',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['SUE002']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Simon Oberdi
        $usersByCode['SUE003'] = User::firstOrCreate(
            ['email' => 's.obedi@lmi-utilities.com'],
            [
                'name'     => 'Simon Oberdi',
                'password' => Hash::make('0249711964'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE003'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE003'],
            [
                'first_name'        => 'Simon',
                'last_name'         => 'Oberdi',
                'email'             => 's.obedi@lmi-utilities.com',
                'phone'             => '0249711964',
                'date_of_birth'     => '1988-07-26',
                'hire_date'         => '2008-01-02',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE003']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Dennis Gaisie
        $usersByCode['SUE004'] = User::firstOrCreate(
            ['email' => 'd.gaisie@lmi-utilities.com'],
            [
                'name'     => 'Dennis Gaisie',
                'password' => Hash::make('0246856413'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE004'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE004'],
            [
                'first_name'        => 'Dennis',
                'last_name'         => 'Gaisie',
                'email'             => 'd.gaisie@lmi-utilities.com',
                'phone'             => '0246856413',
                'date_of_birth'     => '1986-07-03',
                'hire_date'         => '2009-01-03',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE004']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Gordon Frimpong
        $usersByCode['SUE005'] = User::firstOrCreate(
            ['email' => 'y.frimpong@lmi-utilities.com'],
            [
                'name'     => 'Gordon Frimpong',
                'password' => Hash::make('0264259113'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE005'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE005'],
            [
                'first_name'        => 'Gordon',
                'last_name'         => 'Frimpong',
                'email'             => 'y.frimpong@lmi-utilities.com',
                'phone'             => '0264259113',
                'date_of_birth'     => '1972-12-12',
                'hire_date'         => '2011-05-01',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUE005']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Joseph Kyei Mensah
        $usersByCode['SUE006'] = User::firstOrCreate(
            ['email' => 'j.kyeimensah@lmi-utilities.com'],
            [
                'name'     => 'Joseph Kyei Mensah',
                'password' => Hash::make('0277638263'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE006'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE006'],
            [
                'first_name'        => 'Joseph',
                'last_name'         => 'Kyei Mensah',
                'email'             => 'j.kyeimensah@lmi-utilities.com',
                'phone'             => '0277638263',
                'date_of_birth'     => '1968-12-30',
                'hire_date'         => '2013-01-28',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUE006']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Jacob Numotsu
        $usersByCode['SUE007'] = User::firstOrCreate(
            ['email' => 'j.numotsu@lmi-utilities.com'],
            [
                'name'     => 'Jacob Numotsu',
                'password' => Hash::make('0243041113'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE007'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE007'],
            [
                'first_name'        => 'Jacob',
                'last_name'         => 'Numotsu',
                'email'             => 'j.numotsu@lmi-utilities.com',
                'phone'             => '0243041113',
                'date_of_birth'     => '1983-03-05',
                'hire_date'         => '2014-01-10',
                'employment_status' => 'active',
                'job_title'         => 'OPS',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['SUE007']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Martin Tetteh
        $usersByCode['SUE010'] = User::firstOrCreate(
            ['email' => 'm.tetteh@lmi-utilities.com'],
            [
                'name'     => 'Martin Tetteh',
                'password' => Hash::make('0249294589'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE010'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE010'],
            [
                'first_name'        => 'Martin',
                'last_name'         => 'Tetteh',
                'email'             => 'm.tetteh@lmi-utilities.com',
                'phone'             => '0249294589',
                'date_of_birth'     => '1987-10-23',
                'hire_date'         => '2016-01-06',
                'employment_status' => 'active',
                'job_title'         => 'OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE010']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Joseph Kasrivi
        $usersByCode['SUE011'] = User::firstOrCreate(
            ['email' => 'j.kasrivi@lmi-utilities.com'],
            [
                'name'     => 'Joseph Kasrivi',
                'password' => Hash::make('0248878727'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE011'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE011'],
            [
                'first_name'        => 'Joseph',
                'last_name'         => 'Kasrivi',
                'email'             => 'j.kasrivi@lmi-utilities.com',
                'phone'             => '0248878727',
                'date_of_birth'     => '1986-08-22',
                'hire_date'         => '2016-01-06',
                'employment_status' => 'active',
                'job_title'         => 'OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE011']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Anthony Dadzie
        $usersByCode['SUE012'] = User::firstOrCreate(
            ['email' => 'a.dadzie@lmi-utilities.com'],
            [
                'name'     => 'Anthony Dadzie',
                'password' => Hash::make('0241015375'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE012'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE012'],
            [
                'first_name'        => 'Anthony',
                'last_name'         => 'Dadzie',
                'email'             => 'a.dadzie@lmi-utilities.com',
                'phone'             => '0241015375',
                'date_of_birth'     => '1989-10-06',
                'hire_date'         => '2016-01-06',
                'employment_status' => 'active',
                'job_title'         => 'OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE012']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Jesse Dwumah
        $usersByCode['SUE013'] = User::firstOrCreate(
            ['email' => 'j.obeng@lmi-utilities.com'],
            [
                'name'     => 'Jesse Dwumah',
                'password' => Hash::make('0268023612'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE013'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE013'],
            [
                'first_name'        => 'Jesse',
                'last_name'         => 'Dwumah',
                'email'             => 'j.obeng@lmi-utilities.com',
                'phone'             => '0268023612',
                'date_of_birth'     => '1990-07-16',
                'hire_date'         => '2016-12-01',
                'employment_status' => 'active',
                'job_title'         => 'AMT',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SUE013']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Richmond Appiah-Kubi
        $usersByCode['SUE014'] = User::firstOrCreate(
            ['email' => 'r.appiah-kubi@lmi-utilities.com'],
            [
                'name'     => 'Richmond Appiah-Kubi',
                'password' => Hash::make('0277807396'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE014'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE014'],
            [
                'first_name'        => 'Richmond',
                'last_name'         => 'Appiah-Kubi',
                'email'             => 'r.appiah-kubi@lmi-utilities.com',
                'phone'             => '0277807396',
                'date_of_birth'     => '1976-12-08',
                'hire_date'         => '2016-03-16',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUE014']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Selase Donkor
        $usersByCode['SUE015'] = User::firstOrCreate(
            ['email' => 's.donkor@lmi-utilities.com'],
            [
                'name'     => 'Selase Donkor',
                'password' => Hash::make('0272442382'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE015'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE015'],
            [
                'first_name'        => 'Selase',
                'last_name'         => 'Donkor',
                'email'             => 's.donkor@lmi-utilities.com',
                'phone'             => '0272442382',
                'date_of_birth'     => '1989-08-29',
                'hire_date'         => '2017-01-03',
                'employment_status' => 'active',
                'job_title'         => 'OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE015']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Vincent Darpoh
        $usersByCode['SUE016'] = User::firstOrCreate(
            ['email' => 'v.darpoh@lmi-utilities.com'],
            [
                'name'     => 'Vincent Darpoh',
                'password' => Hash::make('0243489147'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE016'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE016'],
            [
                'first_name'        => 'Vincent',
                'last_name'         => 'Darpoh',
                'email'             => 'v.darpoh@lmi-utilities.com',
                'phone'             => '0243489147',
                'date_of_birth'     => '1981-06-14',
                'hire_date'         => '2017-01-03',
                'employment_status' => 'active',
                'job_title'         => 'OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE016']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Elvis Edjeodji
        $usersByCode['SUE019'] = User::firstOrCreate(
            ['email' => 'e.edjeodji@lmi-utilities.com'],
            [
                'name'     => 'Elvis Edjeodji',
                'password' => Hash::make('0243267525'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE019'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE019'],
            [
                'first_name'        => 'Elvis',
                'last_name'         => 'Edjeodji',
                'email'             => 'e.edjeodji@lmi-utilities.com',
                'phone'             => '0243267525',
                'date_of_birth'     => '1978-12-05',
                'hire_date'         => '2017-08-07',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUE019']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Abdul-Latif Essah
        $usersByCode['SUE021'] = User::firstOrCreate(
            ['email' => 'l.abdul@lmi-utilities.com'],
            [
                'name'     => 'Abdul-Latif Essah',
                'password' => Hash::make('0249381482'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE021'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE021'],
            [
                'first_name'        => 'Abdul-Latif',
                'last_name'         => 'Essah',
                'email'             => 'l.abdul@lmi-utilities.com',
                'phone'             => '0249381482',
                'date_of_birth'     => '1983-07-08',
                'hire_date'         => '2018-03-01',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE021']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Bernard Teye
        $usersByCode['SUE023'] = User::firstOrCreate(
            ['email' => 'b.teye@lmi-utilities.com'],
            [
                'name'     => 'Bernard Teye',
                'password' => Hash::make('0548311690'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE023'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE023'],
            [
                'first_name'        => 'Bernard',
                'last_name'         => 'Teye',
                'email'             => 'b.teye@lmi-utilities.com',
                'phone'             => '0548311690',
                'date_of_birth'     => '1994-05-25',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE023']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Victor Mordey
        $usersByCode['SUE024'] = User::firstOrCreate(
            ['email' => 'v.mordey@lmi-utilities.com'],
            [
                'name'     => 'Victor Mordey',
                'password' => Hash::make('0241326080'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE024'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE024'],
            [
                'first_name'        => 'Victor',
                'last_name'         => 'Mordey',
                'email'             => 'v.mordey@lmi-utilities.com',
                'phone'             => '0241326080',
                'date_of_birth'     => '1993-04-03',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'MS',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['SUE024']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Seth Kwafo
        $usersByCode['SUE025'] = User::firstOrCreate(
            ['email' => 's.kwafo@lmi-utilities.com'],
            [
                'name'     => 'Seth Kwafo',
                'password' => Hash::make('0249024436'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE025'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE025'],
            [
                'first_name'        => 'Seth',
                'last_name'         => 'Kwafo',
                'email'             => 's.kwafo@lmi-utilities.com',
                'phone'             => '0249024436',
                'date_of_birth'     => '1991-01-23',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'OT',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['SUE025']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Elvis Barata Agbenyo
        $usersByCode['SUE026'] = User::firstOrCreate(
            ['email' => 'e.agbenyo@lmi-utilities.com'],
            [
                'name'     => 'Elvis Barata Agbenyo',
                'password' => Hash::make('0241720145'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE026'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE026'],
            [
                'first_name'        => 'Elvis',
                'last_name'         => 'Barata Agbenyo',
                'email'             => 'e.agbenyo@lmi-utilities.com',
                'phone'             => '0241720145',
                'date_of_birth'     => '1989-10-16',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE026']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr John Agbemedu
        $usersByCode['SUE027'] = User::firstOrCreate(
            ['email' => 'j.agbemedu@lmi-utilities.com'],
            [
                'name'     => 'John Agbemedu',
                'password' => Hash::make('0244061501'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE027'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE027'],
            [
                'first_name'        => 'John',
                'last_name'         => 'Agbemedu',
                'email'             => 'j.agbemedu@lmi-utilities.com',
                'phone'             => '0244061501',
                'date_of_birth'     => '1981-02-23',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUE027']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Francis Quainoo
        $usersByCode['SUE028'] = User::firstOrCreate(
            ['email' => 'f.quainoo@lmi-utilities.com'],
            [
                'name'     => 'Francis Quainoo',
                'password' => Hash::make('0247722492'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE028'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE028'],
            [
                'first_name'        => 'Francis',
                'last_name'         => 'Quainoo',
                'email'             => 'f.quainoo@lmi-utilities.com',
                'phone'             => '0247722492',
                'date_of_birth'     => '1988-08-06',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE028']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Abibu Awale
        $usersByCode['SUE029'] = User::firstOrCreate(
            ['email' => 'a.abibu@lmi-utilities.com'],
            [
                'name'     => 'Abibu Awale',
                'password' => Hash::make('0279400422'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE029'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE029'],
            [
                'first_name'        => 'Abibu',
                'last_name'         => 'Awale',
                'email'             => 'a.abibu@lmi-utilities.com',
                'phone'             => '0279400422',
                'date_of_birth'     => '1979-03-08',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUE029']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Samuel Appoh
        $usersByCode['SUE030'] = User::firstOrCreate(
            ['email' => 's.appoh@lmi-utilities.com'],
            [
                'name'     => 'Samuel Appoh',
                'password' => Hash::make('0555637850'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE030'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE030'],
            [
                'first_name'        => 'Samuel',
                'last_name'         => 'Appoh',
                'email'             => 's.appoh@lmi-utilities.com',
                'phone'             => '0555637850',
                'date_of_birth'     => '1990-09-01',
                'hire_date'         => '2018-11-01',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUE030']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Davis Mensah
        $usersByCode['SUE031'] = User::firstOrCreate(
            ['email' => 'd.mensah@lmi-utilities.com'],
            [
                'name'     => 'Davis Mensah',
                'password' => Hash::make('0544662623'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE031'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE031'],
            [
                'first_name'        => 'Davis',
                'last_name'         => 'Mensah',
                'email'             => 'd.mensah@lmi-utilities.com',
                'phone'             => '0544662623',
                'date_of_birth'     => '1990-12-16',
                'hire_date'         => '2018-12-03',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUE031']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Ms Elizabeth Antwi
        $usersByCode['SUE033'] = User::firstOrCreate(
            ['email' => 'e.antwi@lmi-utilities.com'],
            [
                'name'     => 'Elizabeth Antwi',
                'password' => Hash::make('0543955327'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE033'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE033'],
            [
                'first_name'        => 'Elizabeth',
                'last_name'         => 'Antwi',
                'email'             => 'e.antwi@lmi-utilities.com',
                'phone'             => '0543955327',
                'date_of_birth'     => '1996-05-26',
                'hire_date'         => '2021-02-08',
                'employment_status' => 'active',
                'job_title'         => 'ACCO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE033']->id,
                'department_id'     => $departments['FA__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Jeffrey Osei
        $usersByCode['SUE034'] = User::firstOrCreate(
            ['email' => 'j.osei@lmi-utilities.com'],
            [
                'name'     => 'Jeffrey Osei',
                'password' => Hash::make('0271571496'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE034'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE034'],
            [
                'first_name'        => 'Jeffrey',
                'last_name'         => 'Osei',
                'email'             => 'j.osei@lmi-utilities.com',
                'phone'             => '0271571496',
                'date_of_birth'     => '1992-11-27',
                'hire_date'         => '2022-01-04',
                'employment_status' => 'active',
                'job_title'         => 'SO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SUE034']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Joel Adjorsu
        $usersByCode['SUE035'] = User::firstOrCreate(
            ['email' => 'j.adjorsu@lmi-utilities.com'],
            [
                'name'     => 'Joel Adjorsu',
                'password' => Hash::make('0274347544'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE035'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE035'],
            [
                'first_name'        => 'Joel',
                'last_name'         => 'Adjorsu',
                'email'             => 'j.adjorsu@lmi-utilities.com',
                'phone'             => '0274347544',
                'date_of_birth'     => '1998-07-28',
                'hire_date'         => '2022-05-04',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE035']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Eric Apodey
        $usersByCode['SUE037'] = User::firstOrCreate(
            ['email' => 'e.apodey@lmi.utilities.com'],
            [
                'name'     => 'Eric Apodey',
                'password' => Hash::make('0546501497'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE037'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE037'],
            [
                'first_name'        => 'Eric',
                'last_name'         => 'Apodey',
                'email'             => 'e.apodey@lmi.utilities.com',
                'phone'             => '0546501497',
                'date_of_birth'     => '1992-06-16',
                'hire_date'         => '2023-08-15',
                'employment_status' => 'active',
                'job_title'         => 'EOMT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE037']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Isaac Bagna-Moare
        $usersByCode['SUE038'] = User::firstOrCreate(
            ['email' => 'i.moare@lmi-utilities.com'],
            [
                'name'     => 'Isaac Bagna-Moare',
                'password' => Hash::make('0240314139'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE038'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE038'],
            [
                'first_name'        => 'Isaac',
                'last_name'         => 'Bagna-Moare',
                'email'             => 'i.moare@lmi-utilities.com',
                'phone'             => '0240314139',
                'date_of_birth'     => '1989-06-17',
                'hire_date'         => '2023-11-01',
                'employment_status' => 'active',
                'job_title'         => 'OMT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE038']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Emmanuel Eduawor
        $usersByCode['SUE039'] = User::firstOrCreate(
            ['email' => 'e.eduawor@lmi-utilities.com'],
            [
                'name'     => 'Emmanuel Eduawor',
                'password' => Hash::make('0547426069'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE039'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE039'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Eduawor',
                'email'             => 'e.eduawor@lmi-utilities.com',
                'phone'             => '0547426069',
                'date_of_birth'     => '1999-06-02',
                'hire_date'         => '2025-09-01',
                'employment_status' => 'active',
                'job_title'         => 'M&OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE039']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Williams Prempeh
        $usersByCode['SUE040'] = User::firstOrCreate(
            ['email' => 'williamsprempeh2020@gmail.com'],
            [
                'name'     => 'Williams Prempeh',
                'password' => Hash::make('0547982020'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE040'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE040'],
            [
                'first_name'        => 'Williams',
                'last_name'         => 'Prempeh',
                'email'             => 'williamsprempeh2020@gmail.com',
                'phone'             => '0547982020',
                'date_of_birth'     => '2000-04-13',
                'hire_date'         => '2025-11-01',
                'employment_status' => 'active',
                'job_title'         => 'OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE040']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Isaac Semordzi
        $usersByCode['SUE041'] = User::firstOrCreate(
            ['email' => 'i.semordzi@lmi-utilities.com'],
            [
                'name'     => 'Isaac Semordzi',
                'password' => Hash::make('0547091542'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE041'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE041'],
            [
                'first_name'        => 'Isaac',
                'last_name'         => 'Semordzi',
                'email'             => 'i.semordzi@lmi-utilities.com',
                'phone'             => '0547091542',
                'date_of_birth'     => '1999-06-02',
                'hire_date'         => '2026-03-01',
                'employment_status' => 'active',
                'job_title'         => 'M&OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE041']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Emmanuel Azumah Osman
        $usersByCode['SUE042'] = User::firstOrCreate(
            ['email' => 'e.osman@lmi-utilities.com'],
            [
                'name'     => 'Emmanuel Azumah Osman',
                'password' => Hash::make('0549043242'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE042'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE042'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Azumah Osman',
                'email'             => 'e.osman@lmi-utilities.com',
                'phone'             => '0549043242',
                'date_of_birth'     => '2000-06-30',
                'hire_date'         => '2026-03-01',
                'employment_status' => 'active',
                'job_title'         => 'M&OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE042']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Richard Awuni Adafebila
        $usersByCode['SUE043'] = User::firstOrCreate(
            ['email' => 'r.adafebila@lmi-utilities.com'],
            [
                'name'     => 'Richard Awuni Adafebila',
                'password' => Hash::make('0245181355'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUE043'] = Employee::firstOrCreate(
            ['employee_id' => 'SUE043'],
            [
                'first_name'        => 'Richard',
                'last_name'         => 'Awuni Adafebila',
                'email'             => 'r.adafebila@lmi-utilities.com',
                'phone'             => '0245181355',
                'date_of_birth'     => '1992-09-08',
                'hire_date'         => '2026-03-16',
                'employment_status' => 'active',
                'job_title'         => 'M&OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUE043']->id,
                'department_id'     => $departments['EO__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Adlai Kofi Opoku-Boamah
        $usersByCode['SUG001'] = User::firstOrCreate(
            ['email' => 'a.opoku-boamah@lmi-utilities.com'],
            [
                'name'     => 'Adlai Kofi Opoku-Boamah',
                'password' => Hash::make('0244732082'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG001'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG001'],
            [
                'first_name'        => 'Adlai',
                'last_name'         => 'Kofi Opoku-Boamah',
                'email'             => 'a.opoku-boamah@lmi-utilities.com',
                'phone'             => '0244732082',
                'date_of_birth'     => '1968-04-26',
                'hire_date'         => '2012-04-02',
                'employment_status' => 'active',
                'job_title'         => 'MD',
                'job_grade'         => '14',
                'user_id'           => $usersByCode['SUG001']->id,
                'department_id'     => $departments['GM__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Albert Aggrey
        $usersByCode['SUG004'] = User::firstOrCreate(
            ['email' => 'a.aggrey@lmi-utilities.com'],
            [
                'name'     => 'Albert Aggrey',
                'password' => Hash::make('0202653239'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG004'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG004'],
            [
                'first_name'        => 'Albert',
                'last_name'         => 'Aggrey',
                'email'             => 'a.aggrey@lmi-utilities.com',
                'phone'             => '0202653239',
                'date_of_birth'     => '1991-05-06',
                'hire_date'         => '2016-01-12',
                'employment_status' => 'active',
                'job_title'         => 'MBRPE',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['SUG004']->id,
                'department_id'     => $departments['EO__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Frank Yirenkyi
        $usersByCode['SUG005'] = User::firstOrCreate(
            ['email' => 'f.yirenkyi@lmi-utilities.com'],
            [
                'name'     => 'Frank Yirenkyi',
                'password' => Hash::make('0249980828'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG005'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG005'],
            [
                'first_name'        => 'Frank',
                'last_name'         => 'Yirenkyi',
                'email'             => 'f.yirenkyi@lmi-utilities.com',
                'phone'             => '0249980828',
                'date_of_birth'     => '1982-05-31',
                'hire_date'         => '2017-04-03',
                'employment_status' => 'active',
                'job_title'         => 'EHSM',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SUG005']->id,
                'department_id'     => $departments['HS__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Ms Christiana Tsiri
        $usersByCode['SUG006'] = User::firstOrCreate(
            ['email' => 'c.tsiri@lmi-utilities.com'],
            [
                'name'     => 'Christiana Tsiri',
                'password' => Hash::make('0557362460'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG006'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG006'],
            [
                'first_name'        => 'Christiana',
                'last_name'         => 'Tsiri',
                'email'             => 'c.tsiri@lmi-utilities.com',
                'phone'             => '0557362460',
                'date_of_birth'     => '1995-12-24',
                'hire_date'         => '2017-04-04',
                'employment_status' => 'active',
                'job_title'         => 'CL',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUG006']->id,
                'department_id'     => $departments['ADM__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Stephen Appiagyei
        $usersByCode['SUG007'] = User::firstOrCreate(
            ['email' => 's.appiagyei@lmi-utilities.com'],
            [
                'name'     => 'Stephen Appiagyei',
                'password' => Hash::make('0548932515'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG007'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG007'],
            [
                'first_name'        => 'Stephen',
                'last_name'         => 'Appiagyei',
                'email'             => 's.appiagyei@lmi-utilities.com',
                'phone'             => '0548932515',
                'date_of_birth'     => '1973-06-01',
                'hire_date'         => '2017-08-28',
                'employment_status' => 'active',
                'job_title'         => 'CL',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUG007']->id,
                'department_id'     => $departments['ADM__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Francis Atikpah
        $usersByCode['SUG008'] = User::firstOrCreate(
            ['email' => 'f.atikpah@lmi-utilities.com'],
            [
                'name'     => 'Francis Atikpah',
                'password' => Hash::make('0240504759'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG008'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG008'],
            [
                'first_name'        => 'Francis',
                'last_name'         => 'Atikpah',
                'email'             => 'f.atikpah@lmi-utilities.com',
                'phone'             => '0240504759',
                'date_of_birth'     => '1980-11-15',
                'hire_date'         => '2017-09-28',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUG008']->id,
                'department_id'     => $departments['ADM__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr George Quainoo
        $usersByCode['SUG011'] = User::firstOrCreate(
            ['email' => 'g.quainoo@lmi-utilities.com'],
            [
                'name'     => 'George Quainoo',
                'password' => Hash::make('0246818201'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG011'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG011'],
            [
                'first_name'        => 'George',
                'last_name'         => 'Quainoo',
                'email'             => 'g.quainoo@lmi-utilities.com',
                'phone'             => '0246818201',
                'date_of_birth'     => '1973-05-24',
                'hire_date'         => '2019-01-07',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUG011']->id,
                'department_id'     => $departments['ADM__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Jeanluc Adjini
        $usersByCode['SUG014'] = User::firstOrCreate(
            ['email' => 'j.adjini@lmi-utilities.com'],
            [
                'name'     => 'Jeanluc Adjini',
                'password' => Hash::make('0558105012'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG014'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG014'],
            [
                'first_name'        => 'Jeanluc',
                'last_name'         => 'Adjini',
                'email'             => 'j.adjini@lmi-utilities.com',
                'phone'             => '0558105012',
                'date_of_birth'     => '1990-10-15',
                'hire_date'         => '2020-11-26',
                'employment_status' => 'active',
                'job_title'         => 'DMM',
                'job_grade'         => '1',
                'user_id'           => $usersByCode['SUG014']->id,
                'department_id'     => $departments['ADM__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Ernest Quansah
        $usersByCode['SUG016'] = User::firstOrCreate(
            ['email' => 'e.quansah@lmi-utilities.com'],
            [
                'name'     => 'Ernest Quansah',
                'password' => Hash::make('0244156989'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG016'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG016'],
            [
                'first_name'        => 'Ernest',
                'last_name'         => 'Quansah',
                'email'             => 'e.quansah@lmi-utilities.com',
                'phone'             => '0244156989',
                'date_of_birth'     => '1988-10-20',
                'hire_date'         => '2021-04-01',
                'employment_status' => 'active',
                'job_title'         => 'ACCT',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SUG016']->id,
                'department_id'     => $departments['FA__EPC']->id,
                'company_id'        => $companies['EPC']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Miss Lily Oboshie Torgbor
        $usersByCode['SUG019'] = User::firstOrCreate(
            ['email' => 'l.torgbor@lmi-utilities.com'],
            [
                'name'     => 'Miss Lily Oboshie Torgbor',
                'password' => Hash::make('0249160114'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG019'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG019'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Lily Oboshie Torgbor',
                'email'             => 'l.torgbor@lmi-utilities.com',
                'phone'             => '0249160114',
                'date_of_birth'     => '1993-05-14',
                'hire_date'         => '2015-01-15',
                'employment_status' => 'active',
                'job_title'         => 'BO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SUG019']->id,
                'department_id'     => $departments['MO__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mrs Pearl Afari
        $usersByCode['SUG020'] = User::firstOrCreate(
            ['email' => 'p.afari@lmi-utilities.com'],
            [
                'name'     => 'Pearl Afari',
                'password' => Hash::make('0243130513'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG020'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG020'],
            [
                'first_name'        => 'Pearl',
                'last_name'         => 'Afari',
                'email'             => 'p.afari@lmi-utilities.com',
                'phone'             => '0243130513',
                'date_of_birth'     => '1982-04-12',
                'hire_date'         => '2022-07-04',
                'employment_status' => 'active',
                'job_title'         => 'ADMO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUG020']->id,
                'department_id'     => $departments['ADM__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Matthew Akatey
        $usersByCode['SUG021'] = User::firstOrCreate(
            ['email' => 'm.akatey@lmi-utilities.com'],
            [
                'name'     => 'Matthew Akatey',
                'password' => Hash::make('0244635224'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG021'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG021'],
            [
                'first_name'        => 'Matthew',
                'last_name'         => 'Akatey',
                'email'             => 'm.akatey@lmi-utilities.com',
                'phone'             => '0244635224',
                'date_of_birth'     => '1976-09-12',
                'hire_date'         => '2022-12-01',
                'employment_status' => 'active',
                'job_title'         => 'GMEO',
                'job_grade'         => '12',
                'user_id'           => $usersByCode['SUG021']->id,
                'department_id'     => $departments['EO__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Jake Martey-Teye
        $usersByCode['SUG022'] = User::firstOrCreate(
            ['email' => 'j.martey-teye@lmi-utilities.com'],
            [
                'name'     => 'Jake Martey-Teye',
                'password' => Hash::make('0247592006'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG022'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG022'],
            [
                'first_name'        => 'Jake',
                'last_name'         => 'Martey-Teye',
                'email'             => 'j.martey-teye@lmi-utilities.com',
                'phone'             => '0247592006',
                'date_of_birth'     => '1994-04-04',
                'hire_date'         => '2022-12-01',
                'employment_status' => 'active',
                'job_title'         => 'BDO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUG022']->id,
                'department_id'     => $departments['CSER__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mrs Akosua Kwateng
        $usersByCode['SUG024'] = User::firstOrCreate(
            ['email' => 'a.kwateng@lmi-utilities.com'],
            [
                'name'     => 'Akosua Kwateng',
                'password' => Hash::make('0263314568'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG024'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG024'],
            [
                'first_name'        => 'Akosua',
                'last_name'         => 'Kwateng',
                'email'             => 'a.kwateng@lmi-utilities.com',
                'phone'             => '0263314568',
                'date_of_birth'     => '1997-06-22',
                'hire_date'         => '2023-01-03',
                'employment_status' => 'active',
                'job_title'         => 'ACCC',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['SUG024']->id,
                'department_id'     => $departments['FA__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mrs Georgiette Gyatowa Ghartey
        $usersByCode['SUG027'] = User::firstOrCreate(
            ['email' => 'g.ghartey@lmi-utilities.com'],
            [
                'name'     => 'Georgiette Gyatowa Ghartey',
                'password' => Hash::make('0249792295'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG027'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG027'],
            [
                'first_name'        => 'Georgiette',
                'last_name'         => 'Gyatowa Ghartey',
                'email'             => 'g.ghartey@lmi-utilities.com',
                'phone'             => '0249792295',
                'date_of_birth'     => '1989-04-21',
                'hire_date'         => '2024-03-04',
                'employment_status' => 'active',
                'job_title'         => 'CEXO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUG027']->id,
                'department_id'     => $departments['CSER__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Miss Sandra Esinam Sosu-Dees
        $usersByCode['SUG029'] = User::firstOrCreate(
            ['email' => 's.sosu-dees@lmi-utilities.com'],
            [
                'name'     => 'Miss Sandra Esinam Sosu-Dees',
                'password' => Hash::make('0542995354'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG029'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG029'],
            [
                'first_name'        => 'Miss',
                'last_name'         => 'Sandra Esinam Sosu-Dees',
                'email'             => 's.sosu-dees@lmi-utilities.com',
                'phone'             => '0542995354',
                'date_of_birth'     => '1993-09-18',
                'hire_date'         => '2024-05-06',
                'employment_status' => 'active',
                'job_title'         => 'PAMD',
                'job_grade'         => '6',
                'user_id'           => $usersByCode['SUG029']->id,
                'department_id'     => $departments['ADM__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Ishmael Kofi Owusu Asare
        $usersByCode['SUG030'] = User::firstOrCreate(
            ['email' => 'i.asare@lmi-utilities.com'],
            [
                'name'     => 'Ishmael Kofi Owusu Asare',
                'password' => Hash::make('0248235512'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG030'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG030'],
            [
                'first_name'        => 'Ishmael',
                'last_name'         => 'Kofi Owusu Asare',
                'email'             => 'i.asare@lmi-utilities.com',
                'phone'             => '0248235512',
                'date_of_birth'     => '1995-02-24',
                'hire_date'         => '2024-05-06',
                'employment_status' => 'active',
                'job_title'         => 'HSO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUG030']->id,
                'department_id'     => $departments['HS__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Aryaah Aryeequaye
        $usersByCode['SUG031'] = User::firstOrCreate(
            ['email' => 'a.aryeequaye@lmi-utilities.com'],
            [
                'name'     => 'Aryaah Aryeequaye',
                'password' => Hash::make('0546014430'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG031'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG031'],
            [
                'first_name'        => 'Aryaah',
                'last_name'         => 'Aryeequaye',
                'email'             => 'a.aryeequaye@lmi-utilities.com',
                'phone'             => '0546014430',
                'date_of_birth'     => '1983-01-30',
                'hire_date'         => '2024-05-31',
                'employment_status' => 'active',
                'job_title'         => 'BDM',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['SUG031']->id,
                'department_id'     => $departments['CSER__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Sampson Kwose Kelinzala
        $usersByCode['SUG032'] = User::firstOrCreate(
            ['email' => 's.kelinzala@lmi-utilities.com'],
            [
                'name'     => 'Sampson Kwose Kelinzala',
                'password' => Hash::make('0546014577'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG032'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG032'],
            [
                'first_name'        => 'Sampson',
                'last_name'         => 'Kwose Kelinzala',
                'email'             => 's.kelinzala@lmi-utilities.com',
                'phone'             => '0546014577',
                'date_of_birth'     => '1995-01-28',
                'hire_date'         => '2024-07-02',
                'employment_status' => 'active',
                'job_title'         => 'BDO',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUG032']->id,
                'department_id'     => $departments['CSER__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Emmanuel Anane
        $usersByCode['SUG033'] = User::firstOrCreate(
            ['email' => 'e.anane@lmi-utilities.com'],
            [
                'name'     => 'Emmanuel Anane',
                'password' => Hash::make('0271675049'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG033'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG033'],
            [
                'first_name'        => 'Emmanuel',
                'last_name'         => 'Anane',
                'email'             => 'e.anane@lmi-utilities.com',
                'phone'             => '0271675049',
                'date_of_birth'     => '1993-11-10',
                'hire_date'         => '2022-07-04',
                'employment_status' => 'active',
                'job_title'         => 'FAM',
                'job_grade'         => '10',
                'user_id'           => $usersByCode['SUG033']->id,
                'department_id'     => $departments['FA__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Jemistan Joel Jehu-Appiah
        $usersByCode['SUG034'] = User::firstOrCreate(
            ['email' => 'j.appiah@lmi-utilities.com'],
            [
                'name'     => 'Jemistan Joel Jehu-Appiah',
                'password' => Hash::make('0245044654'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG034'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG034'],
            [
                'first_name'        => 'Jemistan',
                'last_name'         => 'Joel Jehu-Appiah',
                'email'             => 'j.appiah@lmi-utilities.com',
                'phone'             => '0245044654',
                'date_of_birth'     => '1982-12-17',
                'hire_date'         => '2025-01-08',
                'employment_status' => 'active',
                'job_title'         => 'HRBP',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SUG034']->id,
                'department_id'     => $departments['HR__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Ms Yesutor Elorm Abotsi
        $usersByCode['SUG035'] = User::firstOrCreate(
            ['email' => 'y.abotsi@lmi-utilities.com'],
            [
                'name'     => 'Yesutor Elorm Abotsi',
                'password' => Hash::make('0556633670'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG035'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG035'],
            [
                'first_name'        => 'Yesutor',
                'last_name'         => 'Elorm Abotsi',
                'email'             => 'y.abotsi@lmi-utilities.com',
                'phone'             => '0556633670',
                'date_of_birth'     => '1998-11-07',
                'hire_date'         => '2020-09-18',
                'employment_status' => 'active',
                'job_title'         => 'ADMA',
                'job_grade'         => '2',
                'user_id'           => $usersByCode['SUG035']->id,
                'department_id'     => $departments['ADM__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Richard Tekpor
        $usersByCode['SUG036'] = User::firstOrCreate(
            ['email' => 'r.tekpor@lmi-utilities.com'],
            [
                'name'     => 'Richard Tekpor',
                'password' => Hash::make('0248687642'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUG036'] = Employee::firstOrCreate(
            ['employee_id' => 'SUG036'],
            [
                'first_name'        => 'Richard',
                'last_name'         => 'Tekpor',
                'email'             => 'r.tekpor@lmi-utilities.com',
                'phone'             => '0248687642',
                'date_of_birth'     => '1993-03-29',
                'hire_date'         => '2017-09-04',
                'employment_status' => 'active',
                'job_title'         => 'SDPE',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['SUG036']->id,
                'department_id'     => $departments['EO__UT']->id,
                'company_id'        => $companies['UT']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Edward Papa Annan
        $usersByCode['SUH003'] = User::firstOrCreate(
            ['email' => 'e.annan@lmi-utilities.com'],
            [
                'name'     => 'Edward Papa Annan',
                'password' => Hash::make('0553959626'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUH003'] = Employee::firstOrCreate(
            ['employee_id' => 'SUH003'],
            [
                'first_name'        => 'Edward',
                'last_name'         => 'Papa Annan',
                'email'             => 'e.annan@lmi-utilities.com',
                'phone'             => '0553959626',
                'date_of_birth'     => '2001-04-25',
                'hire_date'         => '2024-11-18',
                'employment_status' => 'active',
                'job_title'         => 'OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUH003']->id,
                'department_id'     => $departments['EO__HEL']->id,
                'company_id'        => $companies['HEL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Henry Hlorgbey
        $usersByCode['SUH004'] = User::firstOrCreate(
            ['email' => 'h.hlorgbey@lmi-utilities.com'],
            [
                'name'     => 'Henry Hlorgbey',
                'password' => Hash::make('0201594443'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUH004'] = Employee::firstOrCreate(
            ['employee_id' => 'SUH004'],
            [
                'first_name'        => 'Henry',
                'last_name'         => 'Hlorgbey',
                'email'             => 'h.hlorgbey@lmi-utilities.com',
                'phone'             => '0201594443',
                'date_of_birth'     => '1983-06-10',
                'hire_date'         => '2014-01-10',
                'employment_status' => 'active',
                'job_title'         => 'AM',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SUH004']->id,
                'department_id'     => $departments['EO__HEL']->id,
                'company_id'        => $companies['HEL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Salifu Abdul-Rahman
        $usersByCode['SUH005'] = User::firstOrCreate(
            ['email' => 'AbdulSwahla@gmail.com'],
            [
                'name'     => 'Salifu Abdul-Rahman',
                'password' => Hash::make('0249660316'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUH005'] = Employee::firstOrCreate(
            ['employee_id' => 'SUH005'],
            [
                'first_name'        => 'Salifu',
                'last_name'         => 'Abdul-Rahman',
                'email'             => 'AbdulSwahla@gmail.com',
                'phone'             => '0249660316',
                'date_of_birth'     => '2000-07-12',
                'hire_date'         => '2025-11-01',
                'employment_status' => 'active',
                'job_title'         => 'OT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUH005']->id,
                'department_id'     => $departments['EO__HEL']->id,
                'company_id'        => $companies['HEL']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Ernest Wryter
        $usersByCode['SUW002'] = User::firstOrCreate(
            ['email' => 'e.wryter@lmi-utilities.com'],
            [
                'name'     => 'Ernest Wryter',
                'password' => Hash::make('0243217056'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUW002'] = Employee::firstOrCreate(
            ['employee_id' => 'SUW002'],
            [
                'first_name'        => 'Ernest',
                'last_name'         => 'Wryter',
                'email'             => 'e.wryter@lmi-utilities.com',
                'phone'             => '0243217056',
                'date_of_birth'     => '1980-12-22',
                'hire_date'         => '2020-11-02',
                'employment_status' => 'active',
                'job_title'         => 'MT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUW002']->id,
                'department_id'     => $departments['EO__SW']->id,
                'company_id'        => $companies['SW']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Obed Minkah
        $usersByCode['SUW003'] = User::firstOrCreate(
            ['email' => 'o.minkah@lmi-utilities.com'],
            [
                'name'     => 'Obed Minkah',
                'password' => Hash::make('0247990571'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUW003'] = Employee::firstOrCreate(
            ['employee_id' => 'SUW003'],
            [
                'first_name'        => 'Obed',
                'last_name'         => 'Minkah',
                'email'             => 'o.minkah@lmi-utilities.com',
                'phone'             => '0247990571',
                'date_of_birth'     => '1985-05-28',
                'hire_date'         => '2021-01-04',
                'employment_status' => 'active',
                'job_title'         => 'PMGR',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['SUW003']->id,
                'department_id'     => $departments['EO__SW']->id,
                'company_id'        => $companies['SW']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Mark Teiko Codjoe
        $usersByCode['SUW007'] = User::firstOrCreate(
            ['email' => 'm.codjoe@lmi-utilities.com'],
            [
                'name'     => 'Mark Teiko Codjoe',
                'password' => Hash::make('0244606859'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUW007'] = Employee::firstOrCreate(
            ['employee_id' => 'SUW007'],
            [
                'first_name'        => 'Mark',
                'last_name'         => 'Teiko Codjoe',
                'email'             => 'm.codjoe@lmi-utilities.com',
                'phone'             => '0244606859',
                'date_of_birth'     => '1961-04-19',
                'hire_date'         => '2023-08-01',
                'employment_status' => 'active',
                'job_title'         => 'PMW',
                'job_grade'         => '9',
                'user_id'           => $usersByCode['SUW007']->id,
                'department_id'     => $departments['EO__SW']->id,
                'company_id'        => $companies['SW']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Anthony Arhin
        $usersByCode['SUW009'] = User::firstOrCreate(
            ['email' => 'a.arhin@lmi-utilities.com'],
            [
                'name'     => 'Anthony Arhin',
                'password' => Hash::make('0202998005'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUW009'] = Employee::firstOrCreate(
            ['employee_id' => 'SUW009'],
            [
                'first_name'        => 'Anthony',
                'last_name'         => 'Arhin',
                'email'             => 'a.arhin@lmi-utilities.com',
                'phone'             => '0202998005',
                'date_of_birth'     => '1987-12-29',
                'hire_date'         => '2017-01-03',
                'employment_status' => 'active',
                'job_title'         => 'AENGR',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SUW009']->id,
                'department_id'     => $departments['EO__SW']->id,
                'company_id'        => $companies['SW']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Matthew Gyimah
        $usersByCode['SUW010'] = User::firstOrCreate(
            ['email' => 'm.gyimah@lmi-utilities.com'],
            [
                'name'     => 'Matthew Gyimah',
                'password' => Hash::make('0249615498'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUW010'] = Employee::firstOrCreate(
            ['employee_id' => 'SUW010'],
            [
                'first_name'        => 'Matthew',
                'last_name'         => 'Gyimah',
                'email'             => 'm.gyimah@lmi-utilities.com',
                'phone'             => '0249615498',
                'date_of_birth'     => '1991-09-05',
                'hire_date'         => '2025-04-02',
                'employment_status' => 'active',
                'job_title'         => 'PT',
                'job_grade'         => '4',
                'user_id'           => $usersByCode['SUW010']->id,
                'department_id'     => $departments['EO__SW']->id,
                'company_id'        => $companies['SW']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Ms Mercy Yeboah
        $usersByCode['SUW011'] = User::firstOrCreate(
            ['email' => 'm.yeboah@lmi-utilities.com'],
            [
                'name'     => 'Mercy Yeboah',
                'password' => Hash::make('0261659722'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUW011'] = Employee::firstOrCreate(
            ['employee_id' => 'SUW011'],
            [
                'first_name'        => 'Mercy',
                'last_name'         => 'Yeboah',
                'email'             => 'm.yeboah@lmi-utilities.com',
                'phone'             => '0261659722',
                'date_of_birth'     => '1990-12-28',
                'hire_date'         => '2020-10-01',
                'employment_status' => 'active',
                'job_title'         => 'BO',
                'job_grade'         => '3',
                'user_id'           => $usersByCode['SUW011']->id,
                'department_id'     => $departments['FA__SW']->id,
                'company_id'        => $companies['SW']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Wisdom Kpekpena
        $usersByCode['SUW012'] = User::firstOrCreate(
            ['email' => 'w.kpekpena@lmi-utilities.com'],
            [
                'name'     => 'Wisdom Kpekpena',
                'password' => Hash::make('0249509393'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUW012'] = Employee::firstOrCreate(
            ['employee_id' => 'SUW012'],
            [
                'first_name'        => 'Wisdom',
                'last_name'         => 'Kpekpena',
                'email'             => 'w.kpekpena@lmi-utilities.com',
                'phone'             => '0249509393',
                'date_of_birth'     => '1987-10-11',
                'hire_date'         => '2025-07-01',
                'employment_status' => 'active',
                'job_title'         => 'ACCT',
                'job_grade'         => '8',
                'user_id'           => $usersByCode['SUW012']->id,
                'department_id'     => $departments['FA__SW']->id,
                'company_id'        => $companies['SW']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Desmond Kuuchi
        $usersByCode['SUW013'] = User::firstOrCreate(
            ['email' => 'd.kuuchi@lmi-utilities.com'],
            [
                'name'     => 'Desmond Kuuchi',
                'password' => Hash::make('0593831541'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['SUW013'] = Employee::firstOrCreate(
            ['employee_id' => 'SUW013'],
            [
                'first_name'        => 'Desmond',
                'last_name'         => 'Kuuchi',
                'email'             => 'd.kuuchi@lmi-utilities.com',
                'phone'             => '0593831541',
                'date_of_birth'     => '2002-03-19',
                'hire_date'         => '2026-03-16',
                'employment_status' => 'active',
                'job_title'         => 'MT_OO',
                'job_grade'         => '5',
                'user_id'           => $usersByCode['SUW013']->id,
                'department_id'     => $departments['EO__SW']->id,
                'company_id'        => $companies['SW']->id,
                'subsidiary_id'     => $subsidiaries['LMI_UT']->id,
            ]
        );

        // Mr Brian Tiren Kipchillat
        $usersByCode['MBE076'] = User::firstOrCreate(
            ['email' => 'b.kipchillat@lmi-shamrock.com'],
            [
                'name'     => 'Brian Tiren Kipchillat',
                'password' => Hash::make('00254717179633'),
                'role'     => 'employee',
            ]
        );
        $employeesByCode['MBE076'] = Employee::firstOrCreate(
            ['employee_id' => 'MBE076'],
            [
                'first_name'        => 'Brian',
                'last_name'         => 'Tiren Kipchillat',
                'email'             => 'b.kipchillat@lmi-shamrock.com',
                'phone'             => '00254717179633',
                'date_of_birth'     => '1996-06-08',
                'hire_date'         => '2026-03-25',
                'employment_status' => 'active',
                'job_title'         => 'PE',
                'job_grade'         => '7',
                'user_id'           => $usersByCode['MBE076']->id,
                'department_id'     => $departments['PRD__MBE']->id,
                'company_id'        => $companies['MBE']->id,
                'subsidiary_id'     => $subsidiaries['LMI_SH']->id,
            ]
        );

        // ============================================================
        // 5. ASSIGN MANAGERS (Pass 2: update manager_id via Reports To)
        // ============================================================

        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLW005']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['LD004']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['LD005']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['LD003'])) {
            $employeesByCode['LD006']->update(['manager_id' => $usersByCode['LD003']->id]);
        }
        if (isset($usersByCode['LD004'])) {
            $employeesByCode['LD008']->update(['manager_id' => $usersByCode['LD004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI001']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI002']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI004']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI005']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI006']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI007']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI009']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI012']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI014']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI019']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI020']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI022']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI025']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI029']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHQ004']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHQ005']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHQ006']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHQ009']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LLW023'])) {
            $employeesByCode['LLW024']->update(['manager_id' => $usersByCode['LLW023']->id]);
        }
        if (isset($usersByCode['LLW019'])) {
            $employeesByCode['LLW028']->update(['manager_id' => $usersByCode['LLW019']->id]);
        }
        if (isset($usersByCode['LLW005'])) {
            $employeesByCode['LLW033']->update(['manager_id' => $usersByCode['LLW005']->id]);
        }
        if (isset($usersByCode['LLG001'])) {
            $employeesByCode['LLW038']->update(['manager_id' => $usersByCode['LLG001']->id]);
        }
        if (isset($usersByCode['SHC001'])) {
            $employeesByCode['SHC050']->update(['manager_id' => $usersByCode['SHC001']->id]);
        }
        if (isset($usersByCode['SHJ070'])) {
            $employeesByCode['SHL001']->update(['manager_id' => $usersByCode['SHJ070']->id]);
        }
        if (isset($usersByCode['SHJ070'])) {
            $employeesByCode['SHL003']->update(['manager_id' => $usersByCode['SHJ070']->id]);
        }
        if (isset($usersByCode['SHJ070'])) {
            $employeesByCode['SHL004']->update(['manager_id' => $usersByCode['SHJ070']->id]);
        }
        if (isset($usersByCode['LD005'])) {
            $employeesByCode['LD003']->update(['manager_id' => $usersByCode['LD005']->id]);
        }
        if (isset($usersByCode['LHO010'])) {
            $employeesByCode['LHD002']->update(['manager_id' => $usersByCode['LHO010']->id]);
        }
        if (isset($usersByCode['LHO010'])) {
            $employeesByCode['LHD004']->update(['manager_id' => $usersByCode['LHO010']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHD005']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['LHD035'])) {
            $employeesByCode['LHD009']->update(['manager_id' => $usersByCode['LHD035']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHD010']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['LHD035'])) {
            $employeesByCode['LHD012']->update(['manager_id' => $usersByCode['LHD035']->id]);
        }
        if (isset($usersByCode['LHO010'])) {
            $employeesByCode['LHD015']->update(['manager_id' => $usersByCode['LHO010']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHD025']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHD035'])) {
            $employeesByCode['LHD027']->update(['manager_id' => $usersByCode['LHD035']->id]);
        }
        if (isset($usersByCode['LHD032'])) {
            $employeesByCode['LHD028']->update(['manager_id' => $usersByCode['LHD032']->id]);
        }
        if (isset($usersByCode['LHD012'])) {
            $employeesByCode['LHD029']->update(['manager_id' => $usersByCode['LHD012']->id]);
        }
        if (isset($usersByCode['LHD027'])) {
            $employeesByCode['LHD030']->update(['manager_id' => $usersByCode['LHD027']->id]);
        }
        if (isset($usersByCode['LHD041'])) {
            $employeesByCode['LHD031']->update(['manager_id' => $usersByCode['LHD041']->id]);
        }
        if (isset($usersByCode['LHD035'])) {
            $employeesByCode['LHD032']->update(['manager_id' => $usersByCode['LHD035']->id]);
        }
        if (isset($usersByCode['LHD041'])) {
            $employeesByCode['LHD033']->update(['manager_id' => $usersByCode['LHD041']->id]);
        }
        if (isset($usersByCode['LHD027'])) {
            $employeesByCode['LHD034']->update(['manager_id' => $usersByCode['LHD027']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHD035']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['LHD009'])) {
            $employeesByCode['LHD037']->update(['manager_id' => $usersByCode['LHD009']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHD038']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['LHD035'])) {
            $employeesByCode['LHD041']->update(['manager_id' => $usersByCode['LHD035']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHD042']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['LHO034'])) {
            $employeesByCode['LHD043']->update(['manager_id' => $usersByCode['LHO034']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI021']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI044']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['LHI045']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO036'])) {
            $employeesByCode['LHO004']->update(['manager_id' => $usersByCode['LHO036']->id]);
        }
        if (isset($usersByCode['LHO031'])) {
            $employeesByCode['LHO005']->update(['manager_id' => $usersByCode['LHO031']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHO009']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['LHO037'])) {
            $employeesByCode['LHO010']->update(['manager_id' => $usersByCode['LHO037']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHO013']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['LHO010'])) {
            $employeesByCode['LHO014']->update(['manager_id' => $usersByCode['LHO010']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHO015']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHO018']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['LHO031'])) {
            $employeesByCode['LHO019']->update(['manager_id' => $usersByCode['LHO031']->id]);
        }
        if (isset($usersByCode['LHO037'])) {
            $employeesByCode['LHO026']->update(['manager_id' => $usersByCode['LHO037']->id]);
        }
        if (isset($usersByCode['LHO031'])) {
            $employeesByCode['LHO027']->update(['manager_id' => $usersByCode['LHO031']->id]);
        }
        if (isset($usersByCode['LHO031'])) {
            $employeesByCode['LHO028']->update(['manager_id' => $usersByCode['LHO031']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LHO031']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHO010'])) {
            $employeesByCode['LHO033']->update(['manager_id' => $usersByCode['LHO010']->id]);
        }
        if (isset($usersByCode['LHO036'])) {
            $employeesByCode['LHO034']->update(['manager_id' => $usersByCode['LHO036']->id]);
        }
        if (isset($usersByCode['LHO031'])) {
            $employeesByCode['LHO035']->update(['manager_id' => $usersByCode['LHO031']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['LHO036']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['LHQ041'])) {
            $employeesByCode['LHO037']->update(['manager_id' => $usersByCode['LHQ041']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LHQ002']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['LHQ007']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LHQ008']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LHQ011']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHQ053'])) {
            $employeesByCode['LHQ014']->update(['manager_id' => $usersByCode['LHQ053']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LHQ017']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['LHQ019']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['LHQ053'])) {
            $employeesByCode['LHQ021']->update(['manager_id' => $usersByCode['LHQ053']->id]);
        }
        if (isset($usersByCode['LHQ053'])) {
            $employeesByCode['LHQ023']->update(['manager_id' => $usersByCode['LHQ053']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LHQ024']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['LHQ033']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['LHQ033'])) {
            $employeesByCode['LHQ039']->update(['manager_id' => $usersByCode['LHQ033']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['LHQ041']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LHQ051']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHQ041'])) {
            $employeesByCode['LHQ053']->update(['manager_id' => $usersByCode['LHQ041']->id]);
        }
        if (isset($usersByCode['LHQ033'])) {
            $employeesByCode['LHQ054']->update(['manager_id' => $usersByCode['LHQ033']->id]);
        }
        if (isset($usersByCode['LHQ041'])) {
            $employeesByCode['LHQ057']->update(['manager_id' => $usersByCode['LHQ041']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LHQ058']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHQ053'])) {
            $employeesByCode['LHQ059']->update(['manager_id' => $usersByCode['LHQ053']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['LHQ060']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['LHQ041'])) {
            $employeesByCode['LHQ062']->update(['manager_id' => $usersByCode['LHQ041']->id]);
        }
        if (isset($usersByCode['LHQ033'])) {
            $employeesByCode['LHQ064']->update(['manager_id' => $usersByCode['LHQ033']->id]);
        }
        if (isset($usersByCode['LHQ007'])) {
            $employeesByCode['LHQ065']->update(['manager_id' => $usersByCode['LHQ007']->id]);
        }
        if (isset($usersByCode['LHQ033'])) {
            $employeesByCode['LHQ066']->update(['manager_id' => $usersByCode['LHQ033']->id]);
        }
        if (isset($usersByCode['LHQ053'])) {
            $employeesByCode['LHQ068']->update(['manager_id' => $usersByCode['LHQ053']->id]);
        }
        if (isset($usersByCode['LHQ062'])) {
            $employeesByCode['LHQ070']->update(['manager_id' => $usersByCode['LHQ062']->id]);
        }
        if (isset($usersByCode['LHQ053'])) {
            $employeesByCode['LHQ072']->update(['manager_id' => $usersByCode['LHQ053']->id]);
        }
        if (isset($usersByCode['LHQ033'])) {
            $employeesByCode['LHQ073']->update(['manager_id' => $usersByCode['LHQ033']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LHQ074']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['SUW003'])) {
            $employeesByCode['LHQ077']->update(['manager_id' => $usersByCode['SUW003']->id]);
        }
        if (isset($usersByCode['LD005'])) {
            $employeesByCode['LHQ078']->update(['manager_id' => $usersByCode['LD005']->id]);
        }
        if (isset($usersByCode['SFI002'])) {
            $employeesByCode['LHQ079']->update(['manager_id' => $usersByCode['SFI002']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LHQ080']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LHQ007'])) {
            $employeesByCode['LHQ081']->update(['manager_id' => $usersByCode['LHQ007']->id]);
        }
        if (isset($usersByCode['LHQ007'])) {
            $employeesByCode['LHQ082']->update(['manager_id' => $usersByCode['LHQ007']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLG001']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LLG001'])) {
            $employeesByCode['LLG003']->update(['manager_id' => $usersByCode['LLG001']->id]);
        }
        if (isset($usersByCode['LLG001'])) {
            $employeesByCode['LLG005']->update(['manager_id' => $usersByCode['LLG001']->id]);
        }
        if (isset($usersByCode['LLG001'])) {
            $employeesByCode['LLG006']->update(['manager_id' => $usersByCode['LLG001']->id]);
        }
        if (isset($usersByCode['LLG001'])) {
            $employeesByCode['LLG021']->update(['manager_id' => $usersByCode['LLG001']->id]);
        }
        if (isset($usersByCode['LLG001'])) {
            $employeesByCode['LLG022']->update(['manager_id' => $usersByCode['LLG001']->id]);
        }
        if (isset($usersByCode['LLG001'])) {
            $employeesByCode['LLG024']->update(['manager_id' => $usersByCode['LLG001']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLW001']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['LLW007']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLW008']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LLW023'])) {
            $employeesByCode['LLW009']->update(['manager_id' => $usersByCode['LLW023']->id]);
        }
        if (isset($usersByCode['LLW005'])) {
            $employeesByCode['LLW010']->update(['manager_id' => $usersByCode['LLW005']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLW017']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['LLW019']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LLW023'])) {
            $employeesByCode['LLW022']->update(['manager_id' => $usersByCode['LLW023']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLW023']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LLW023'])) {
            $employeesByCode['LLW025']->update(['manager_id' => $usersByCode['LLW023']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLW026']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLW027']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LLW008'])) {
            $employeesByCode['LLW029']->update(['manager_id' => $usersByCode['LLW008']->id]);
        }
        if (isset($usersByCode['LLW008'])) {
            $employeesByCode['LLW030']->update(['manager_id' => $usersByCode['LLW008']->id]);
        }
        if (isset($usersByCode['LLW019'])) {
            $employeesByCode['LLW031']->update(['manager_id' => $usersByCode['LLW019']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLW032']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LLW008'])) {
            $employeesByCode['LLW036']->update(['manager_id' => $usersByCode['LLW008']->id]);
        }
        if (isset($usersByCode['LLW023'])) {
            $employeesByCode['LLW037']->update(['manager_id' => $usersByCode['LLW023']->id]);
        }
        if (isset($usersByCode['LLW019'])) {
            $employeesByCode['LLW039']->update(['manager_id' => $usersByCode['LLW019']->id]);
        }
        if (isset($usersByCode['LLW007'])) {
            $employeesByCode['LLW040']->update(['manager_id' => $usersByCode['LLW007']->id]);
        }
        if (isset($usersByCode['LLW019'])) {
            $employeesByCode['LLW042']->update(['manager_id' => $usersByCode['LLW019']->id]);
        }
        if (isset($usersByCode['LLW019'])) {
            $employeesByCode['LPH003']->update(['manager_id' => $usersByCode['LLW019']->id]);
        }
        if (isset($usersByCode['LLW019'])) {
            $employeesByCode['LPH004']->update(['manager_id' => $usersByCode['LLW019']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH019']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH020']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH023']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH025']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH027']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH028']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH035']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH041']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LLW019'])) {
            $employeesByCode['LPH042']->update(['manager_id' => $usersByCode['LLW019']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH047']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH054']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH057']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH060']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH062']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH064']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH072']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH076']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH078']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH079']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH080']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH081']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH082']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH083']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH085']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LLW019'])) {
            $employeesByCode['LPH086']->update(['manager_id' => $usersByCode['LLW019']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH087']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH088']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH089']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH090']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH091']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH092']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH093']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH094']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH096']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH097']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH098']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH099']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH100']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['LPH102']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH103']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH104']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['LPH001'])) {
            $employeesByCode['LPH105']->update(['manager_id' => $usersByCode['LPH001']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE006']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE010']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE014']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE023']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE026']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE014'])) {
            $employeesByCode['MBE029']->update(['manager_id' => $usersByCode['MBE014']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['MBE031']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE034']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE039']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE043']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE044']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE045']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE049']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE031'])) {
            $employeesByCode['MBE051']->update(['manager_id' => $usersByCode['MBE031']->id]);
        }
        if (isset($usersByCode['SHC102'])) {
            $employeesByCode['MBE052']->update(['manager_id' => $usersByCode['SHC102']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE053']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE055']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['LHQ041'])) {
            $employeesByCode['MBE056']->update(['manager_id' => $usersByCode['LHQ041']->id]);
        }
        if (isset($usersByCode['SUG005'])) {
            $employeesByCode['MBE057']->update(['manager_id' => $usersByCode['SUG005']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE059']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE060']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE061']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE063']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE064']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['SHC102'])) {
            $employeesByCode['MBE065']->update(['manager_id' => $usersByCode['SHC102']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE067']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE068']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE069']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE070']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
        if (isset($usersByCode['SHC102'])) {
            $employeesByCode['MBE073']->update(['manager_id' => $usersByCode['SHC102']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['PMH001']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['PMH002']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHO004'])) {
            $employeesByCode['PMH003']->update(['manager_id' => $usersByCode['LHO004']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['PMH004']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['PMH006']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['PMH007']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['PMH008']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['PMH009']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['PMH004'])) {
            $employeesByCode['PMH010']->update(['manager_id' => $usersByCode['PMH004']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SFI002']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SFI007'])) {
            $employeesByCode['SFI003']->update(['manager_id' => $usersByCode['SFI007']->id]);
        }
        if (isset($usersByCode['SFI009'])) {
            $employeesByCode['SFI004']->update(['manager_id' => $usersByCode['SFI009']->id]);
        }
        if (isset($usersByCode['SFI007'])) {
            $employeesByCode['SFI005']->update(['manager_id' => $usersByCode['SFI007']->id]);
        }
        if (isset($usersByCode['SFI009'])) {
            $employeesByCode['SFI006']->update(['manager_id' => $usersByCode['SFI009']->id]);
        }
        if (isset($usersByCode['SFI002'])) {
            $employeesByCode['SFI007']->update(['manager_id' => $usersByCode['SFI002']->id]);
        }
        if (isset($usersByCode['SFI002'])) {
            $employeesByCode['SFI008']->update(['manager_id' => $usersByCode['SFI002']->id]);
        }
        if (isset($usersByCode['SFI002'])) {
            $employeesByCode['SFI009']->update(['manager_id' => $usersByCode['SFI002']->id]);
        }
        if (isset($usersByCode['SHC093'])) {
            $employeesByCode['SHC001']->update(['manager_id' => $usersByCode['SHC093']->id]);
        }
        if (isset($usersByCode['SHC093'])) {
            $employeesByCode['SHC002']->update(['manager_id' => $usersByCode['SHC093']->id]);
        }
        if (isset($usersByCode['SHC093'])) {
            $employeesByCode['SHC003']->update(['manager_id' => $usersByCode['SHC093']->id]);
        }
        if (isset($usersByCode['SHC002'])) {
            $employeesByCode['SHC008']->update(['manager_id' => $usersByCode['SHC002']->id]);
        }
        if (isset($usersByCode['SHC125'])) {
            $employeesByCode['SHC023']->update(['manager_id' => $usersByCode['SHC125']->id]);
        }
        if (isset($usersByCode['SHC106'])) {
            $employeesByCode['SHC028']->update(['manager_id' => $usersByCode['SHC106']->id]);
        }
        if (isset($usersByCode['SHC093'])) {
            $employeesByCode['SHC034']->update(['manager_id' => $usersByCode['SHC093']->id]);
        }
        if (isset($usersByCode['SHC120'])) {
            $employeesByCode['SHC068']->update(['manager_id' => $usersByCode['SHC120']->id]);
        }
        if (isset($usersByCode['SHC106'])) {
            $employeesByCode['SHC069']->update(['manager_id' => $usersByCode['SHC106']->id]);
        }
        if (isset($usersByCode['SHC003'])) {
            $employeesByCode['SHC070']->update(['manager_id' => $usersByCode['SHC003']->id]);
        }
        if (isset($usersByCode['SHC103'])) {
            $employeesByCode['SHC093']->update(['manager_id' => $usersByCode['SHC103']->id]);
        }
        if (isset($usersByCode['SHC105'])) {
            $employeesByCode['SHC096']->update(['manager_id' => $usersByCode['SHC105']->id]);
        }
        if (isset($usersByCode['SHC105'])) {
            $employeesByCode['SHC098']->update(['manager_id' => $usersByCode['SHC105']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['SHC102']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['SHC102'])) {
            $employeesByCode['SHC103']->update(['manager_id' => $usersByCode['SHC102']->id]);
        }
        if (isset($usersByCode['SHC103'])) {
            $employeesByCode['SHC105']->update(['manager_id' => $usersByCode['SHC103']->id]);
        }
        if (isset($usersByCode['SHC107'])) {
            $employeesByCode['SHC106']->update(['manager_id' => $usersByCode['SHC107']->id]);
        }
        if (isset($usersByCode['LHQ041'])) {
            $employeesByCode['SHC107']->update(['manager_id' => $usersByCode['LHQ041']->id]);
        }
        if (isset($usersByCode['SHC105'])) {
            $employeesByCode['SHC111']->update(['manager_id' => $usersByCode['SHC105']->id]);
        }
        if (isset($usersByCode['SHC106'])) {
            $employeesByCode['SHC113']->update(['manager_id' => $usersByCode['SHC106']->id]);
        }
        if (isset($usersByCode['SHC105'])) {
            $employeesByCode['SHC114']->update(['manager_id' => $usersByCode['SHC105']->id]);
        }
        if (isset($usersByCode['SHC003'])) {
            $employeesByCode['SHC117']->update(['manager_id' => $usersByCode['SHC003']->id]);
        }
        if (isset($usersByCode['SHC002'])) {
            $employeesByCode['SHC118']->update(['manager_id' => $usersByCode['SHC002']->id]);
        }
        if (isset($usersByCode['SHC002'])) {
            $employeesByCode['SHC119']->update(['manager_id' => $usersByCode['SHC002']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['SHC120']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['SHC105'])) {
            $employeesByCode['SHC122']->update(['manager_id' => $usersByCode['SHC105']->id]);
        }
        if (isset($usersByCode['SHC093'])) {
            $employeesByCode['SHC123']->update(['manager_id' => $usersByCode['SHC093']->id]);
        }
        if (isset($usersByCode['SHC093'])) {
            $employeesByCode['SHC124']->update(['manager_id' => $usersByCode['SHC093']->id]);
        }
        if (isset($usersByCode['SHC120'])) {
            $employeesByCode['SHC125']->update(['manager_id' => $usersByCode['SHC120']->id]);
        }
        if (isset($usersByCode['SHC120'])) {
            $employeesByCode['SHC126']->update(['manager_id' => $usersByCode['SHC120']->id]);
        }
        if (isset($usersByCode['SHC103'])) {
            $employeesByCode['SHC128']->update(['manager_id' => $usersByCode['SHC103']->id]);
        }
        if (isset($usersByCode['SHC120'])) {
            $employeesByCode['SHC129']->update(['manager_id' => $usersByCode['SHC120']->id]);
        }
        if (isset($usersByCode['SHC103'])) {
            $employeesByCode['SHC130']->update(['manager_id' => $usersByCode['SHC103']->id]);
        }
        if (isset($usersByCode['SHC105'])) {
            $employeesByCode['SHC132']->update(['manager_id' => $usersByCode['SHC105']->id]);
        }
        if (isset($usersByCode['SHC103'])) {
            $employeesByCode['SHC133']->update(['manager_id' => $usersByCode['SHC103']->id]);
        }
        if (isset($usersByCode['SHJ022'])) {
            $employeesByCode['SHJ001']->update(['manager_id' => $usersByCode['SHJ022']->id]);
        }
        if (isset($usersByCode['SHC102'])) {
            $employeesByCode['SHJ002']->update(['manager_id' => $usersByCode['SHC102']->id]);
        }
        if (isset($usersByCode['SHJ090'])) {
            $employeesByCode['SHJ003']->update(['manager_id' => $usersByCode['SHJ090']->id]);
        }
        if (isset($usersByCode['SHJ090'])) {
            $employeesByCode['SHJ022']->update(['manager_id' => $usersByCode['SHJ090']->id]);
        }
        if (isset($usersByCode['SHJ002'])) {
            $employeesByCode['SHJ029']->update(['manager_id' => $usersByCode['SHJ002']->id]);
        }
        if (isset($usersByCode['SHJ090'])) {
            $employeesByCode['SHJ043']->update(['manager_id' => $usersByCode['SHJ090']->id]);
        }
        if (isset($usersByCode['SHJ067'])) {
            $employeesByCode['SHJ049']->update(['manager_id' => $usersByCode['SHJ067']->id]);
        }
        if (isset($usersByCode['SHJ067'])) {
            $employeesByCode['SHJ051']->update(['manager_id' => $usersByCode['SHJ067']->id]);
        }
        if (isset($usersByCode['SHJ090'])) {
            $employeesByCode['SHJ060']->update(['manager_id' => $usersByCode['SHJ090']->id]);
        }
        if (isset($usersByCode['SHJ067'])) {
            $employeesByCode['SHJ063']->update(['manager_id' => $usersByCode['SHJ067']->id]);
        }
        if (isset($usersByCode['SHJ002'])) {
            $employeesByCode['SHJ064']->update(['manager_id' => $usersByCode['SHJ002']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['SHJ067']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHQ041'])) {
            $employeesByCode['SHJ070']->update(['manager_id' => $usersByCode['LHQ041']->id]);
        }
        if (isset($usersByCode['SHJ089'])) {
            $employeesByCode['SHJ075']->update(['manager_id' => $usersByCode['SHJ089']->id]);
        }
        if (isset($usersByCode['SHJ090'])) {
            $employeesByCode['SHJ077']->update(['manager_id' => $usersByCode['SHJ090']->id]);
        }
        if (isset($usersByCode['SHC102'])) {
            $employeesByCode['SHJ079']->update(['manager_id' => $usersByCode['SHC102']->id]);
        }
        if (isset($usersByCode['SHJ002'])) {
            $employeesByCode['SHJ081']->update(['manager_id' => $usersByCode['SHJ002']->id]);
        }
        if (isset($usersByCode['SHC103'])) {
            $employeesByCode['SHJ085']->update(['manager_id' => $usersByCode['SHC103']->id]);
        }
        if (isset($usersByCode['SHJ067'])) {
            $employeesByCode['SHJ086']->update(['manager_id' => $usersByCode['SHJ067']->id]);
        }
        if (isset($usersByCode['SHJ089'])) {
            $employeesByCode['SHJ088']->update(['manager_id' => $usersByCode['SHJ089']->id]);
        }
        if (isset($usersByCode['SHJ070'])) {
            $employeesByCode['SHJ089']->update(['manager_id' => $usersByCode['SHJ070']->id]);
        }
        if (isset($usersByCode['SHC102'])) {
            $employeesByCode['SHJ090']->update(['manager_id' => $usersByCode['SHC102']->id]);
        }
        if (isset($usersByCode['SHJ022'])) {
            $employeesByCode['SHJ091']->update(['manager_id' => $usersByCode['SHJ022']->id]);
        }
        if (isset($usersByCode['SHJ070'])) {
            $employeesByCode['SHL006']->update(['manager_id' => $usersByCode['SHJ070']->id]);
        }
        if (isset($usersByCode['SHJ070'])) {
            $employeesByCode['SHL008']->update(['manager_id' => $usersByCode['SHJ070']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['SUD001']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SUD002']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUD002'])) {
            $employeesByCode['SUD004']->update(['manager_id' => $usersByCode['SUD002']->id]);
        }
        if (isset($usersByCode['SUD002'])) {
            $employeesByCode['SUD006']->update(['manager_id' => $usersByCode['SUD002']->id]);
        }
        if (isset($usersByCode['SUD001'])) {
            $employeesByCode['SUD010']->update(['manager_id' => $usersByCode['SUD001']->id]);
        }
        if (isset($usersByCode['SUE002'])) {
            $employeesByCode['SUE001']->update(['manager_id' => $usersByCode['SUE002']->id]);
        }
        if (isset($usersByCode['SUG021'])) {
            $employeesByCode['SUE002']->update(['manager_id' => $usersByCode['SUG021']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE003']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE004']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE005']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE006']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUE013'])) {
            $employeesByCode['SUE007']->update(['manager_id' => $usersByCode['SUE013']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUE010']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUE011']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUE012']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['SUG021'])) {
            $employeesByCode['SUE013']->update(['manager_id' => $usersByCode['SUG021']->id]);
        }
        if (isset($usersByCode['SUE002'])) {
            $employeesByCode['SUE014']->update(['manager_id' => $usersByCode['SUE002']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUE015']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUE016']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['SUE002'])) {
            $employeesByCode['SUE019']->update(['manager_id' => $usersByCode['SUE002']->id]);
        }
        if (isset($usersByCode['SUE002'])) {
            $employeesByCode['SUE021']->update(['manager_id' => $usersByCode['SUE002']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE023']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUE013'])) {
            $employeesByCode['SUE024']->update(['manager_id' => $usersByCode['SUE013']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUE025']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['SUE002'])) {
            $employeesByCode['SUE026']->update(['manager_id' => $usersByCode['SUE002']->id]);
        }
        if (isset($usersByCode['SUE002'])) {
            $employeesByCode['SUE027']->update(['manager_id' => $usersByCode['SUE002']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE028']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE029']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE030']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE031']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUG033'])) {
            $employeesByCode['SUE033']->update(['manager_id' => $usersByCode['SUG033']->id]);
        }
        if (isset($usersByCode['SUG005'])) {
            $employeesByCode['SUE034']->update(['manager_id' => $usersByCode['SUG005']->id]);
        }
        if (isset($usersByCode['SUE024'])) {
            $employeesByCode['SUE035']->update(['manager_id' => $usersByCode['SUE024']->id]);
        }
        if (isset($usersByCode['SUE002'])) {
            $employeesByCode['SUE037']->update(['manager_id' => $usersByCode['SUE002']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUE038']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUE039']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUE040']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['LHQ001'])) {
            $employeesByCode['SUG001']->update(['manager_id' => $usersByCode['LHQ001']->id]);
        }
        if (isset($usersByCode['SUG021'])) {
            $employeesByCode['SUG004']->update(['manager_id' => $usersByCode['SUG021']->id]);
        }
        if (isset($usersByCode['SUG021'])) {
            $employeesByCode['SUG005']->update(['manager_id' => $usersByCode['SUG021']->id]);
        }
        if (isset($usersByCode['SUW009'])) {
            $employeesByCode['SUG006']->update(['manager_id' => $usersByCode['SUW009']->id]);
        }
        if (isset($usersByCode['SUW009'])) {
            $employeesByCode['SUG007']->update(['manager_id' => $usersByCode['SUW009']->id]);
        }
        if (isset($usersByCode['SUG020'])) {
            $employeesByCode['SUG008']->update(['manager_id' => $usersByCode['SUG020']->id]);
        }
        if (isset($usersByCode['SUG020'])) {
            $employeesByCode['SUG011']->update(['manager_id' => $usersByCode['SUG020']->id]);
        }
        if (isset($usersByCode['SUG020'])) {
            $employeesByCode['SUG014']->update(['manager_id' => $usersByCode['SUG020']->id]);
        }
        if (isset($usersByCode['SUG033'])) {
            $employeesByCode['SUG016']->update(['manager_id' => $usersByCode['SUG033']->id]);
        }
        if (isset($usersByCode['SUG004'])) {
            $employeesByCode['SUG019']->update(['manager_id' => $usersByCode['SUG004']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SUG020']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SUG021']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUG031'])) {
            $employeesByCode['SUG022']->update(['manager_id' => $usersByCode['SUG031']->id]);
        }
        if (isset($usersByCode['SUG033'])) {
            $employeesByCode['SUG024']->update(['manager_id' => $usersByCode['SUG033']->id]);
        }
        if (isset($usersByCode['SUG031'])) {
            $employeesByCode['SUG027']->update(['manager_id' => $usersByCode['SUG031']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SUG029']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUG005'])) {
            $employeesByCode['SUG030']->update(['manager_id' => $usersByCode['SUG005']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SUG031']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUG031'])) {
            $employeesByCode['SUG032']->update(['manager_id' => $usersByCode['SUG031']->id]);
        }
        if (isset($usersByCode['LHQ060'])) {
            $employeesByCode['SUG033']->update(['manager_id' => $usersByCode['LHQ060']->id]);
        }
        if (isset($usersByCode['LHQ041'])) {
            $employeesByCode['SUG034']->update(['manager_id' => $usersByCode['LHQ041']->id]);
        }
        if (isset($usersByCode['SUG020'])) {
            $employeesByCode['SUG035']->update(['manager_id' => $usersByCode['SUG020']->id]);
        }
        if (isset($usersByCode['SUE007'])) {
            $employeesByCode['SUG036']->update(['manager_id' => $usersByCode['SUE007']->id]);
        }
        if (isset($usersByCode['SUH004'])) {
            $employeesByCode['SUH003']->update(['manager_id' => $usersByCode['SUH004']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SUH004']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUH004'])) {
            $employeesByCode['SUH005']->update(['manager_id' => $usersByCode['SUH004']->id]);
        }
        if (isset($usersByCode['SUW009'])) {
            $employeesByCode['SUW002']->update(['manager_id' => $usersByCode['SUW009']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SUW003']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SUW007']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUG001'])) {
            $employeesByCode['SUW009']->update(['manager_id' => $usersByCode['SUG001']->id]);
        }
        if (isset($usersByCode['SUW009'])) {
            $employeesByCode['SUW010']->update(['manager_id' => $usersByCode['SUW009']->id]);
        }
        if (isset($usersByCode['SUG004'])) {
            $employeesByCode['SUW011']->update(['manager_id' => $usersByCode['SUG004']->id]);
        }
        if (isset($usersByCode['SUG033'])) {
            $employeesByCode['SUW012']->update(['manager_id' => $usersByCode['SUG033']->id]);
        }
        if (isset($usersByCode['MBE052'])) {
            $employeesByCode['MBE076']->update(['manager_id' => $usersByCode['MBE052']->id]);
        }
    }
}