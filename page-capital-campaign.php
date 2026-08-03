<?php /* Template Name: Capital Campaign */ ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Capital Campaign | Children's Bible Ministries</title>
<meta name="description" content="Help Children's Bible Ministries retire the remaining investor obligation on its Training Center property and secure this ministry asset for future generations.">
<?php wp_head(); ?>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}body{font-family:'Segoe UI',system-ui,sans-serif;background:#fff;color:#1a2940;}
#w{min-height:100vh;display:flex;flex-direction:column;}
.h{background:linear-gradient(135deg,rgba(10,32,64,.88),rgba(26,54,93,.80));padding:9rem 2rem 4.5rem;}
.hi{max-width:1100px;margin:0 auto;}.bc{font-size:.82rem;color:rgba(255,255,255,.5);margin-bottom:.85rem;}.bc a{color:rgba(255,255,255,.5);text-decoration:none;}
.h h1{font-size:clamp(2.2rem,5vw,3.4rem);font-weight:700;color:#fff;letter-spacing:-.02em;}
.h .tag{color:rgba(255,255,255,.75);font-size:1.1rem;margin-top:.75rem;font-family:'Arial',sans-serif;}
.ib{background:#1a365d;padding:3rem 2rem;text-align:center;}
.ib p{max-width:820px;margin:0 auto;font-size:clamp(1rem,1.8vw,1.2rem);color:rgba(255,255,255,.88);line-height:1.8;font-family:'Arial',sans-serif;}
.s{padding:70px 40px;}.sw{background:#fff;}.sl{background:#f5f7fa;}.sd{background:#0a2040;}
.si{max-width:1100px;margin:0 auto;}.sin{max-width:780px;margin:0 auto;}
.lb{display:inline-block;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#546e8a;margin-bottom:.9rem;}
.sd .lb{color:rgba(255,255,255,.45);}
.s h2{font-size:clamp(1.7rem,3.5vw,2.5rem);font-weight:700;color:#0a2040;margin-bottom:1.25rem;letter-spacing:-.02em;}
.sd h2{color:#fff;}.s h3{font-size:1.05rem;font-weight:700;color:#0a2040;margin:1.5rem 0 .5rem;}
.s p{font-size:1rem;color:#374f6b;line-height:1.8;margin-bottom:1.1rem;font-family:'Arial',sans-serif;}
.sd p{color:rgba(255,255,255,.8);}
.s ul{margin:0 0 1.25rem 1.5rem;}.s ul li{font-size:1rem;color:#374f6b;line-height:1.8;margin-bottom:.4rem;font-family:'Arial',sans-serif;}
.statement{text-align:center;font-style:italic;color:#546e8a;font-size:1.1rem;margin:1.5rem 0;font-family:'Arial',sans-serif;}
.la{display:inline-block;color:#1a6fc4;font-weight:600;font-size:.95rem;text-decoration:none;margin-top:.4rem;margin-right:1.5rem;}
.la:hover{text-decoration:underline;}.la::after{content:' →';}
.glance{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;margin-top:2rem;}
.glance-item{background:#fff;border:1px solid #dce2ea;border-radius:10px;padding:1.5rem;text-align:center;}
.glance-num{font-size:1.5rem;font-weight:700;color:#0a2040;}
.glance-lbl{font-size:.82rem;color:#546e8a;font-family:'Arial',sans-serif;margin-top:.35rem;}
.timeline{display:flex;flex-wrap:wrap;justify-content:center;gap:.5rem;margin:2rem 0;font-family:'Arial',sans-serif;}
.timeline span{background:#0a2040;color:#fff;padding:.5rem 1rem;border-radius:20px;font-size:.85rem;font-weight:700;}
.timeline .arrow{color:#546e8a;font-weight:700;align-self:center;}
.faq-item{border-bottom:1px solid #e2e8f0;padding:1.5rem 0;}
.faq-item h3{margin:0 0 .5rem;}
.faq-item p{margin:0;}
.form-note{background:#fff8e1;border:1px solid #ffe082;border-radius:8px;padding:1.25rem 1.5rem;margin-top:1.5rem;}
.form-note p{font-size:.9rem;color:#5d4037;margin:0;font-family:'Arial',sans-serif;}
.cta{background:#0a2040;padding:65px 40px;text-align:center;}
.cta h2{font-size:clamp(1.6rem,3vw,2.1rem);color:#fff;font-weight:700;margin-bottom:1rem;}
.cta .amount{font-size:2rem;font-weight:700;color:#fff;margin-bottom:.5rem;}
.cta p{font-size:1rem;color:rgba(255,255,255,.78);max-width:560px;margin:0 auto 2.2rem;line-height:1.7;font-family:'Arial',sans-serif;}
.br{display:flex;flex-wrap:wrap;gap:14px;justify-content:center;}
.btn{display:inline-block;padding:13px 28px;background:#fff;color:#0a2040;font-family:'Arial',sans-serif;font-size:15px;font-weight:700;text-decoration:none;border-radius:4px;}.btn:hover{background:#e8eef5;}
.btng{display:inline-block;padding:13px 28px;background:#2e7d32;color:#fff;font-family:'Arial',sans-serif;font-size:15px;font-weight:700;text-decoration:none;border-radius:4px;}.btng:hover{background:#1b5e20;}
.ft{background:#060f1e;padding:30px 40px;color:rgba(255,255,255,.4);font-family:'Arial',sans-serif;font-size:12px;}
.ft-i{max-width:1200px;margin:0 auto;border-top:1px solid rgba(255,255,255,.08);padding-top:18px;}.ft a{color:rgba(255,255,255,.5);text-decoration:none;}
@media(max-width:768px){.s{padding:48px 22px;}.cta{padding:48px 22px;}.br{flex-direction:column;align-items:center;}.glance{grid-template-columns:1fr 1fr;}}
</style>
</head>
<body <?php body_class(); ?>><?php wp_body_open(); ?><?php get_template_part('cbm-nav'); ?>
<div id="w">

<div class="h"><div class="hi">
<p class="bc"><a href="<?php echo home_url();?>">Home</a> &rsaquo; <a href="<?php echo home_url('/strategic-funds');?>">Strategic Funds</a> &rsaquo; Capital Campaign</p>
<h1>Own the Training Center Property</h1>
<p class="tag">Secure the Property. Strengthen the Mission. Multiply the Impact.</p>
</div></div>

<div class="ib"><p>In 2021, God opened the door for Children's Bible Ministries to acquire 48 buildable acres directly adjacent to its Global Headquarters in Tennessee. Today, the Ministry Training Center built on that property is already serving missionaries, interns, pastors, and ministry leaders from across the United States and around the world. The final step remains: retire the remaining investor obligations and fully secure the property for future ministry.</p></div>

<div class="s sw"><div class="si">
<span class="lb">Campaign at a Glance</span>
<h2>Where the Campaign Stands</h2>
<div class="glance">
<div class="glance-item"><div class="glance-num">May 21, 2021</div><div class="glance-lbl">Property Acquired</div></div>
<div class="glance-item"><div class="glance-num">$850,000</div><div class="glance-lbl">Total Acquisition Cost</div></div>
<div class="glance-item"><div class="glance-num">$450,000</div><div class="glance-lbl">Amount Already Provided</div></div>
<div class="glance-item"><div class="glance-num">$400,000</div><div class="glance-lbl">Remaining Need</div></div>
<div class="glance-item"><div class="glance-num">4</div><div class="glance-lbl">Ministry Partners Remaining as Investors</div></div>
<div class="glance-item"><div class="glance-num">None</div><div class="glance-lbl">Bank Debt</div></div>
</div>
<p style="margin-top:1.5rem;">Purpose of the campaign: retire remaining investor obligations and secure full ownership of the Training Center property.</p>
</div></div>

<div class="s sl"><div class="si sin">
<span class="lb">The Story</span>
<h2>Why This Property Matters</h2>
<p>For decades, Children's Bible Ministries prayed for room to grow. The 48 acres that housed the Headquarters from 2000–2021 provided a beautiful home for ministry, but future expansion had met its capacity.</p>
<p>As missionary training, internships, leadership development, and ministry outreach continued to grow, it became increasingly clear that additional property would be necessary. Then God provided. In late 2020, the adjacent property — 48 buildable acres including a lodge and staff cottage — became available through an extraordinary opportunity. Rather than listing the multi-million-dollar property publicly, the owner felt led to offer it directly to CBM for the tax value of $850,000, far below its market value. Within weeks, donors and ministry investors stepped forward to make the purchase possible.</p>
<p>Today, that property serves as the home of the Ministry Training Center and provides the foundation for the development of seven additional ministry-focused structures.</p>
<div class="timeline">
<span>1935</span><span class="arrow">→</span><span>2000</span><span class="arrow">→</span><span>2014</span><span class="arrow">→</span><span>2021</span><span class="arrow">→</span><span>2023</span><span class="arrow">→</span><span>Future</span>
</div>
<p class="statement">This wasn't a spontaneous land purchase — it was the next chapter in a 90-year ministry story.</p>
</div></div>

<div class="s sw"><div class="si sin">
<span class="lb">The Impact</span>
<h2>The Impact Is Multiplied</h2>
<p class="statement">Every missionary trained. Every intern equipped. Every leadership conference hosted. Every Bible seminar conducted. Every prayer gathering held. Every future Gospel worker prepared.</p>
<p>The impact of this property extends far beyond a single location. The Ministry Training Center serves the entire CBM family, strengthening ministry across 23 locations in the United States and abroad. When future missionaries are trained here, children around the world are reached. When leaders are equipped here, churches are strengthened. When interns are discipled here, future ministry is shaped.</p>
<a href="<?php echo home_url('/ministry-training-center');?>" class="la">Learn About the Ministry Training Center</a>
</div></div>

<div class="s sl"><div class="si sin">
<span class="lb">Accountability</span>
<h2>Financial Stewardship</h2>
<p>CBM is committed to responsible stewardship and financial accountability. All gifts designated to this campaign will be used exclusively for retiring remaining investor obligations, securing full ownership of the property, and strengthening long-term ministry sustainability. No portion of campaign gifts will be used for unrelated ministry operations.</p>
<h3>Accountability Practices</h3>
<ul>
<li>Board oversight and board-approved budgets</li>
<li>Independent financial review or audit</li>
<li>Annual IRS Form 990 filings</li>
<li>Restricted fund tracking</li>
<li>Treasurer oversight and external CPA involvement</li>
</ul>
<p>CBM currently carries no bank debt associated with this property. The remaining obligation consists solely of short-term investment notes from 4 ministry partners who helped make the acquisition possible.</p>
<a href="<?php echo home_url('/financials-financial-accountability');?>" class="la">View Financial Accountability</a>
</div></div>

<div class="s sw"><div class="si sin">
<span class="lb">Trusted Voices</span>
<h2>Endorsements</h2>
<p>The opportunity to secure the Training Center property has been endorsed by ministry leaders, board members, volunteers, missionaries, and long-time supporters.</p>
<div class="form-note">
<p>⚠️ <strong>Webmaster note:</strong> Feature endorsement excerpts here with links to full letters. Suggested voices: Board Treasurer, Former National Director, Longtime Volunteer & Donor, CBM UK Ministry Leader, Former Intern Now Serving in Ministry.</p>
</div>
</div></div>

<div class="s sl"><div class="si sin">
<span class="lb">Questions</span>
<h2>Frequently Asked Questions</h2>
<div class="faq-item">
<h3>Why retire investor obligations instead of keeping them?</h3>
<p>Full ownership strengthens CBM's financial position and allows future development to proceed responsibly.</p>
</div>
<div class="faq-item">
<h3>Is this bank debt?</h3>
<p>No. The remaining obligation consists of private investment notes held by 4 ministry partners who helped make the property acquisition possible.</p>
</div>
<div class="faq-item">
<h3>What happens after the property is fully owned?</h3>
<p>CBM will be positioned to move forward with future development plans, including housing, training facilities, and expanded ministry infrastructure.</p>
</div>
<div class="faq-item">
<h3>Can churches, foundations, and donor-advised funds participate?</h3>
<p>Absolutely. This campaign is well-suited for individuals, churches, foundations, donor-advised funds, and estate gifts.</p>
</div>
</div></div>

<div class="cta"><h2>Join Us in Securing the Future</h2>
<div class="amount">$400,000 Remaining</div>
<p>For nearly a century, God has used faithful people to provide what was needed at exactly the right time. This property is already shaping the future of missionary training. Now is the opportunity to secure it for generations to come.</p>
<div class="br">
<a href="https://www.continuetogive.com/cbm" target="_blank" rel="noopener" class="btn">Give to the Capital Campaign</a>
<a href="<?php echo home_url('/ministry-training-center');?>" class="btng">Learn About the Training Center</a>
</div>
<div class="form-note" style="max-width:560px;margin:2rem auto 0;text-align:left;">
<p>⚠️ <strong>Webmaster note:</strong> Add "Request a Campaign Information Packet" and "Contact Us About Major Giving Opportunities" as additional CTAs once those workflows are ready.</p>
</div>
</div>

<footer class="ft"><div class="ft-i"><p>&copy; <?php echo date('Y');?> Children's Bible Ministries, Inc. &bull; <a href="<?php echo home_url('/financials-financial-accountability');?>">Financial Accountability</a> &bull; <a href="<?php echo home_url('/child-protection-safety');?>">Child Protection Policy</a></p></div></footer>

</div><?php wp_footer();?></body></html>
