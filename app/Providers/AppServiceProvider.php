<?php  
  
namespace App\Providers;  
  
use Illuminate\Support\ServiceProvider;  
use Illuminate\Support\Facades\URL;  
use App\Models\Rental;
use App\Observers\RentalObserver;
  
class AppServiceProvider extends ServiceProvider  
{  
   /**  
    * Register any application services.  
    */  
   public function register(): void  
   {  
       //  
   }  
  
   /**  
    * Bootstrap any application services.  
    */  
   public function boot(): void  
   {  
       if (env('APP_ENV') === 'production') {  
           URL::forceScheme('https');  
       }

       // Register observers
       Rental::observe(RentalObserver::class);
   }  
} 