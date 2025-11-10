<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOtpAndEmailVerifiedAtToAllContactsTable extends Migration
{
    public function up()
    {
        Schema::table('all_contacts', function (Blueprint $table) {
            $table->string('otp', 6)->nullable()->after('email'); // 6-digit OTP
            $table->timestamp('email_verified_at')->nullable()->after('otp');
        });
    }

    public function down()
    {
        Schema::table('all_contacts', function (Blueprint $table) {
            $table->dropColumn(['otp', 'email_verified_at']);
        });
    }
}

