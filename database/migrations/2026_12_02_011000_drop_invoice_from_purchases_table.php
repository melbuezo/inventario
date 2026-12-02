<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('purchases', 'invoice')) {
            Schema::table('purchases', function (Blueprint $table) {
                $table->dropColumn('invoice');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('purchases', 'invoice')) {
            Schema::table('purchases',
cat > database/migrations/2026_12_02_011000_drop_invoice_from_purchases_table.php <<'EOF'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('purchases', 'invoice')) {
            Schema::table('purchases', function (Blueprint $table) {
                $table->dropColumn('invoice');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('purchases', 'invoice')) {
            Schema::table('purchases', function (Blueprint $table) {
                $table->string('invoice')->nullable();
            });
        }
    }
};
