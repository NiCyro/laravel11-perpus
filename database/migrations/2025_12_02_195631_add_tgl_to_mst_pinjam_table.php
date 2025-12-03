use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mst_pinjam', function (Blueprint $table) {
            $table->date('tgl_pinjam')->after('ID_Pinjam');
            $table->date('tgl_kembali')->after('tgl_pinjam');
        });
    }

    public function down(): void
    {
        Schema::table('mst_pinjam', function (Blueprint $table) {
            $table->dropColumn(['tgl_pinjam', 'tgl_kembali']);
        });
    }
};
