<?php
/**
 * Plugin URI: https://developers.goosehold.io/#wordpress
 * Plugin Name: Goosehold Card & Share
 * Description: Adds GooseholdCard metadata, age/audience hints, a share shortcode and a machine-readable Goosehold site endpoint.
 * Version: 1.0.1
 * Requires at least: 6.2
 * Text Domain: goosehold-card-share
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Author: Goosehold
 * Author URI: https://goosehold.io/
 * Requires PHP: 8.0
 * License: GPLv2 or later
 */
if(!defined('ABSPATH'))exit;
final class Goosehold_Card_Share {
 const OPT='goosehold_card_options';
 static function init(){add_action('wp_head',[__CLASS__,'meta'],3);add_action('admin_menu',[__CLASS__,'menu']);add_action('admin_init',[__CLASS__,'settings']);add_shortcode('goosehold_share',[__CLASS__,'shortcode']);add_action('rest_api_init',[__CLASS__,'rest']);}
 static function opts(){return wp_parse_args((array)get_option(self::OPT,[]),['age_min'=>0,'audience'=>'general','creator'=>'','auto_button'=>0]);}
 static function menu(){add_options_page('Goosehold Card & Share','Goosehold Card','manage_options','goosehold-card',[__CLASS__,'page']);}
 static function settings(){register_setting('goosehold_card',self::OPT,['sanitize_callback'=>function($v){$aud=in_array(($v['audience']??'general'),['general','children','teen','adult'],true)?$v['audience']:'general';return['age_min'=>max(0,min(18,(int)($v['age_min']??0))),'audience'=>$aud,'creator'=>sanitize_text_field($v['creator']??''),'auto_button'=>empty($v['auto_button'])?0:1];}]);}
 static function page(){if(!current_user_can('manage_options'))return;$o=self::opts();?><div class="wrap"><h1>Goosehold Card & Share</h1><p>GooseholdCard metadata is emitted alongside any Open Graph metadata already provided by your theme/SEO plugin.</p><form method="post" action="options.php"><?php settings_fields('goosehold_card');?><table class="form-table"><tr><th>Minimum age</th><td><input type="number" min="0" max="18" name="<?php echo esc_attr(self::OPT);?>[age_min]" value="<?php echo esc_attr($o['age_min']);?>"><p class="description">0 means general/unrestricted. Use the minimum appropriate age, not the target age.</p></td></tr><tr><th>Audience</th><td><select name="<?php echo esc_attr(self::OPT);?>[audience]"><?php foreach(['general','children','teen','adult'] as$a)echo '<option '.selected($o['audience'],$a,false).'>'.esc_html($a).'</option>';?></select></td></tr><tr><th>Goosehold creator</th><td><input class="regular-text" name="<?php echo esc_attr(self::OPT);?>[creator]" value="<?php echo esc_attr($o['creator']);?>" placeholder="@yourhandle"></td></tr></table><?php submit_button();?></form><h2>Share button</h2><p>Use <code>[goosehold_share]</code> anywhere shortcodes are supported.</p></div><?php }
 static function public_content(){
  if(is_preview()||is_404()||is_search()||is_feed())return false;
  if(!is_singular())return true;
  $post=get_queried_object();
  if(!($post instanceof WP_Post)||!is_post_publicly_viewable($post)||$post->post_password!==''||post_password_required($post))return false;
  if($post->post_type==='product'&&function_exists('wc_get_product')){$product=wc_get_product($post->ID);if(!$product||$product->get_catalog_visibility()==='hidden')return false;}
  return true;
 }
 static function current(){
  $o=self::opts();$title=is_singular()?single_post_title('',false):get_bloginfo('name');$desc='';if(is_singular()){$post=get_queried_object();if($post instanceof WP_Post)$desc=has_excerpt($post)?get_the_excerpt($post):wp_trim_words(wp_strip_all_tags(strip_shortcodes((string)$post->post_content)),32,'…');}$desc=$desc?:get_bloginfo('description');$url=is_singular()?get_permalink():home_url('/');$img='';if(is_singular()&&has_post_thumbnail())$img=(string)get_the_post_thumbnail_url(null,'large');$type=is_singular('post')?'article':(is_singular()?'website':'website');return['title'=>$title,'description'=>$desc,'image'=>$img,'url'=>$url,'type'=>$type,'site_name'=>get_bloginfo('name'),'age_min'=>(int)$o['age_min'],'audience'=>$o['audience'],'creator'=>$o['creator']];
 }
 static function meta(){if(is_admin()||!self::public_content())return;
  if(is_singular('product')&&class_exists('Goosehold_Shopping_WP')&&Goosehold_Shopping_WP::can_publish_product_meta())return;
  $c=self::current();foreach(['title','description','image','url','type','site_name','age_min','audience','creator'] as$k){if($c[$k]===''||$c[$k]===null)continue;echo '<meta property="goosehold:'.esc_attr($k).'" content="'.esc_attr((string)$c[$k]).'">' . "\n";}echo '<link rel="goosehold-card" href="'.esc_url(rest_url('goosehold/v1/site')).'">' . "\n";}
 static function shortcode($atts=[]){if(!self::public_content())return ''; $c=self::current();$u='https://social.goosehold.io/?'.http_build_query(['compose'=>1,'source'=>'website','title'=>$c['title'],'url'=>$c['url'],'text'=>$c['title']]);return '<a class="goosehold-share-button" href="'.esc_url($u).'" target="_blank" rel="noopener">Share to Goosehold</a>';}
 static function rest(){register_rest_route('goosehold/v1','/site',['methods'=>'GET','permission_callback'=>'__return_true','callback'=>function(){return rest_ensure_response(['protocol'=>'GooseholdCard/1','site'=>['name'=>get_bloginfo('name'),'url'=>home_url('/'),'description'=>get_bloginfo('description')],'defaults'=>array_intersect_key(self::opts(),array_flip(['age_min','audience','creator']))]);}]);}
}
Goosehold_Card_Share::init();
