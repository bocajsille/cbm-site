<?php /* Template Name: Leadership Development */ ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Leadership Development | Children's Bible Ministries</title>
<meta name="description" content="Discover how Children's Bible Ministries develops future Christian leaders through camps, mentorship, internships, missionary training, and ministry experience.">
<?php wp_head(); ?>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'Segoe UI',system-ui,sans-serif;background:#fff;color:#1a2940;}
#w{min-height:100vh;display:flex;flex-direction:column;}
.h{background:linear-gradient(135deg,rgba(10,32,64,.88),rgba(26,54,93,.80));padding:9rem 2rem 4.5rem;}
.hi{max-width:1100px;margin:0 auto;}.bc{font-size:.82rem;color:rgba(255,255,255,.5);margin-bottom:.85rem;}.bc a{color:rgba(255,255,255,.5);text-decoration:none;}
.h h1{font-size:clamp(2.2rem,5vw,3.4rem);font-weight:700;color:#fff;letter-spacing:-.02em;line-height:1.1;}
.ib{background:#1a365d;padding:3rem 2rem;text-align:center;}
.ib p{max-width:820px;margin:0 auto;font-size:clamp(1rem,1.8vw,1.2rem);color:rgba(255,255,255,.88);line-height:1.8;font-family:'Arial',sans-serif;}
/* jump bar */
.jump{background:#f5f7fa;border-bottom:1px solid #e1e8f0;padding:.9rem 2rem;}
.jump .si{display:flex;flex-wrap:wrap;gap:.5rem 1.75rem;align-items:center;}
.jump span{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#546e8a;}
.jump a{font-family:'Arial',sans-serif;font-size:.92rem;font-weight:600;color:#1a6fc4;text-decoration:none;}.jump a:hover{text-decoration:underline;}
/* sections */
.s{padding:70px 40px;scroll-margin-top:70px;}.sw{background:#fff;}.sl{background:#f5f7fa;}.sd{background:#0a2040;}
.si{max-width:1100px;margin:0 auto;}
.lb{display:inline-block;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#546e8a;margin-bottom:.9rem;}
.sd .lb{color:rgba(255,255,255,.45);}
.s h2{font-size:clamp(1.7rem,3.5vw,2.5rem);font-weight:700;color:#0a2040;margin-bottom:1.25rem;letter-spacing:-.02em;}
.sd h2{color:#fff;}
.s h3{font-size:1.15rem;font-weight:700;color:#0a2040;margin:1.75rem 0 .6rem;}
.sd h3{color:rgba(255,255,255,.92);}
.s p{font-size:1.02rem;color:#374f6b;line-height:1.8;margin-bottom:1.2rem;font-family:'Arial',sans-serif;}
.sd p{color:rgba(255,255,255,.8);}
.s ul{margin:0 0 1.25rem 1.5rem;}.s ul li{font-size:1rem;color:#374f6b;line-height:1.8;margin-bottom:.3rem;font-family:'Arial',sans-serif;}
.sd ul li{color:rgba(255,255,255,.8);}
.body>p,.body>ul:not(.chips):not(.chain):not(.rel),.body>h3,.body>.statement{max-width:780px;}
.la{display:inline-block;color:#1a6fc4;font-weight:600;font-size:.95rem;text-decoration:none;margin:.4rem 1.5rem 0 0;font-family:'Arial',sans-serif;}
.la:hover{text-decoration:underline;}.la::after{content:' \2192';}
.statement{font-style:italic;color:#0a2040!important;font-size:1.12rem!important;border-left:3px solid #1a365d;padding:.4rem 0 .4rem 1.25rem;margin:1.5rem 0!important;}
/* part divider */
.partband{background:#1a365d;padding:1.1rem 40px;}
.partband span{font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.14em;color:rgba(255,255,255,.85);}
/* pathway graphic */
.pw{list-style:none;margin:2.25rem 0 0;padding:0;display:grid;grid-template-columns:repeat(6,1fr);position:relative;}
.pw::before{content:'';position:absolute;top:34px;left:8.33%;right:8.33%;height:3px;background:linear-gradient(90deg,rgba(255,255,255,.25),#4CAF50);border-radius:2px;}
.pw li{position:relative;text-align:center;padding:0 .5rem;}
.pw a{display:block;text-decoration:none;}
.pw-n{position:relative;display:flex;align-items:center;justify-content:center;width:68px;height:68px;margin:0 auto 1rem;border-radius:50%;background:#1a365d;border:3px solid rgba(255,255,255,.85);color:#fff;font-size:1.4rem;font-weight:700;transition:transform .2s,background .2s;}
.pw li:last-child .pw-n{background:#2e7d32;border-color:#4CAF50;}
.pw a:hover .pw-n{transform:translateY(-3px);background:#2a4f7f;}.pw li:last-child a:hover .pw-n{background:#388e3c;}
.pw-t{display:block;color:#fff;font-weight:700;font-size:1.02rem;line-height:1.3;margin-bottom:.3rem;}
.pw-s{display:block;color:rgba(255,255,255,.6);font-family:'Arial',sans-serif;font-size:.85rem;line-height:1.4;}
.s .pw-note{max-width:none;text-align:center;font-size:.85rem;color:rgba(255,255,255,.45);margin:2rem 0 0;}
/* timeline */
.tl{position:relative;max-width:820px;}
.tl::before{content:'';position:absolute;left:15px;top:8px;bottom:8px;width:3px;background:#dce2ea;}
.tl-item{position:relative;padding-left:3.5rem;margin-bottom:2.5rem;scroll-margin-top:90px;}
.tl-dot{position:absolute;left:5px;top:6px;width:23px;height:23px;border-radius:50%;background:#0a2040;border:4px solid #fff;box-shadow:0 0 0 2px #0a2040;}
.tl-item:last-child .tl-dot{background:#2e7d32;box-shadow:0 0 0 2px #2e7d32;}
.tl-body h3{margin:0 0 .4rem;font-size:1.3rem;}
.tl-body .lb{margin-bottom:.35rem;}
.s p.tl-lead{font-weight:600;color:#0a2040;margin-bottom:.7rem;}
/* chips */
.chips{list-style:none;margin:1.25rem 0 1.5rem!important;display:flex;flex-wrap:wrap;gap:.6rem;}
.s .chips li{background:#fff;border:1px solid #cfd9e6;border-radius:50px;padding:.45rem 1.1rem;font-size:.95rem;color:#0a2040;font-weight:600;margin:0;line-height:1.4;}
.sl .chips li{background:#fff;}.sw .chips li{background:#f5f7fa;}
/* cards */
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;margin:1.75rem 0 1rem;}
.cards-2{grid-template-columns:1fr 1fr;}
.card{background:#fff;border:1px solid #dce2ea;border-radius:10px;padding:1.75rem;transition:box-shadow .2s;}
.card:hover{box-shadow:0 4px 20px rgba(0,0,0,.09);}
.sw .card{background:#f9fafc;}
.card h3{font-size:1.05rem;margin:0 0 .6rem;}
.card p{font-size:.95rem;color:#546e8a;line-height:1.65;margin:0 0 .75rem;}
.card ul{margin:0 0 .5rem 1.25rem;}.card ul li{font-size:.95rem;margin-bottom:.15rem;}
/* steps */
.steps{list-style:none;margin:1.5rem 0;padding:0;counter-reset:steps;max-width:780px;}
.steps>li{counter-increment:steps;padding:1.25rem 1.25rem 1.25rem 4rem;position:relative;border-bottom:1px solid #e8eef5;font-size:1rem;color:#374f6b;line-height:1.7;font-family:'Arial',sans-serif;}
.steps>li::before{content:counter(steps);position:absolute;left:0;top:1.1rem;width:2rem;height:2rem;background:#0a2040;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;}
.steps>li strong{color:#0a2040;display:block;margin-bottom:.25rem;}
.steps>li ul{margin:.6rem 0 0 1.25rem;}
/* G.R.O.W. callout */
.glance{background:#fff;border:1px solid #dce2ea;border-left:5px solid #2e7d32;border-radius:10px;padding:1.75rem 2rem;margin:2rem 0;max-width:780px;box-shadow:0 2px 14px rgba(10,32,64,.06);}
.glance h3{margin:0 0 1rem;font-size:1.2rem;}
.glance dl{display:grid;grid-template-columns:130px 1fr;gap:.9rem 1.5rem;}
.glance dt{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#546e8a;padding-top:.3rem;}
.glance dd{font-family:'Arial',sans-serif;font-size:1rem;color:#374f6b;line-height:1.7;}
.glance dd ul{margin:0 0 0 1.25rem;}
/* history */
.miles{list-style:none;margin:1.5rem 0;padding:0;display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;}
.miles li{border-top:3px solid #0a2040;padding-top:1rem;}
.yr{display:block;font-size:1.8rem;font-weight:700;color:#0a2040;margin-bottom:.4rem;}
.miles p{font-size:.95rem;margin:0;}
/* callout */
.callout{background:#0a2040;border-radius:12px;padding:2rem 2.25rem;margin-top:2.25rem;}
.s .callout h3{color:#fff;margin:0 0 .6rem;font-size:1.3rem;}
.s .callout p{color:rgba(255,255,255,.8);margin-bottom:.8rem;}
.callout .la{color:#8fc3ff;}
/* chain */
.chain{list-style:none;margin:1.75rem 0 1.75rem!important;max-width:640px;}
.s .chain li{position:relative;font-size:clamp(1.1rem,2.2vw,1.4rem);font-weight:600;color:#fff;padding:.9rem 0 .9rem 2.25rem;border-bottom:1px solid rgba(255,255,255,.1);margin:0;}
.chain li::before{content:'\2192';position:absolute;left:0;color:#4CAF50;font-weight:700;}
/* related */
.rel{list-style:none;margin:0!important;display:flex;flex-wrap:wrap;gap:.25rem 2rem;}.s .rel li{margin:0;}
/* CTA + footer */
.cta{background:#0a2040;padding:65px 40px;text-align:center;}
.cta h2{font-size:clamp(1.6rem,3vw,2.1rem);color:#fff;font-weight:700;margin-bottom:1rem;}
.cta p{font-size:1rem;color:rgba(255,255,255,.78);max-width:620px;margin:0 auto 2.2rem;line-height:1.7;font-family:'Arial',sans-serif;}
.br{display:flex;flex-wrap:wrap;gap:14px;justify-content:center;}
.btn{display:inline-block;padding:13px 28px;background:#fff;color:#0a2040;font-family:'Arial',sans-serif;font-size:15px;font-weight:700;text-decoration:none;border-radius:4px;}.btn:hover{background:#e8eef5;}
.btng{display:inline-block;padding:13px 28px;background:#2e7d32;color:#fff;font-family:'Arial',sans-serif;font-size:15px;font-weight:700;text-decoration:none;border-radius:4px;}.btng:hover{background:#1b5e20;}
.ft{background:#060f1e;padding:30px 40px;color:rgba(255,255,255,.4);font-family:'Arial',sans-serif;font-size:12px;}
.ft-i{max-width:1200px;margin:0 auto;border-top:1px solid rgba(255,255,255,.08);padding-top:18px;}.ft a{color:rgba(255,255,255,.5);text-decoration:none;}
@media(max-width:900px){.cards{grid-template-columns:1fr 1fr;}.miles{grid-template-columns:1fr;}}
@media(max-width:768px){
.s{padding:48px 22px;}.cta{padding:48px 22px;}.partband{padding:1rem 22px;}.jump{padding:.9rem 22px;}.br{flex-direction:column;align-items:center;}
.cards,.cards-2{grid-template-columns:1fr;}
.glance{padding:1.5rem;}.glance dl{grid-template-columns:1fr;gap:.2rem;}.glance dd{margin-bottom:.8rem;}
.pw{grid-template-columns:1fr;gap:1.25rem;margin-top:1.75rem;}
.pw::before{top:34px;bottom:34px;left:33px;right:auto;width:3px;height:auto;background:linear-gradient(180deg,rgba(255,255,255,.25),#4CAF50);}
.pw li{text-align:left;padding:0;}.pw a{display:grid;grid-template-columns:68px 1fr;column-gap:1rem;align-items:center;}
.pw-n{margin:0;grid-row:1/3;}.pw-t{margin:0;align-self:end;}.pw-s{align-self:start;}
.s .pw-note{text-align:left;}
}
</style>
</head>
<body <?php body_class(); ?>><?php wp_body_open(); ?><?php get_template_part('cbm-nav'); ?>
<div id="w">

<div class="h"><div class="hi">
<p class="bc"><a href="<?php echo home_url();?>">Home</a> &rsaquo; Training &amp; Calling &rsaquo; Leadership Development</p>
<h1>Leadership Development</h1>
</div></div>

<div class="ib"><p>Children's Bible Ministries believes that leadership development is not an event—it is a journey. From a first week at camp to a lifetime of ministry, CBM invests in people at every stage of growth.</p></div>

<nav class="jump" aria-label="On this page"><div class="si"><span>On this page:</span><a href="#pathway">The Pathway</a><a href="#missionary-training">Missionary &amp; Ministry Training</a><a href="#training-center">The Training Center</a></div></nav>

<div class="s sw" id="approach"><div class="si">
<div class="sh"><span class="lb">Our Approach</span><h2>Developing Leaders for a Lifetime of Service</h2></div><div class="body">
<p>For nearly a century, God has used CBM ministries to help children, teens, young adults, and ministry leaders grow in their faith, discover their gifts, and develop into leaders who influence others for Christ.</p>
<p>Many of today's missionaries, camp directors, pastors, ministry leaders, teachers, and Christian servants first encountered leadership opportunities through a CBM ministry.</p>
<p class="statement">Leadership development begins with discipleship, grows through service, and flourishes through intentional training and mentoring.</p>
</div></div></div>
<div class="s sl" id="camp"><div class="si">
<div class="sh"><span class="lb">Where It Begins</span><h2>Leadership Development Begins at Camp</h2></div><div class="body">
<p>One of the unique strengths of CBM is that leadership development often begins long before someone considers vocational ministry. For many young people, the journey starts as a camper.</p>
<p>As they grow spiritually and demonstrate maturity, they are invited into increasing levels of responsibility and service. Through this progression, young people learn what it means to serve others, work as part of a team, lead with humility, and use their gifts for God's glory.</p>
</div></div></div>
<div class="s sd" id="pathway"><div class="si">
<div class="sh"><span class="lb">The Journey</span><h2>A Typical Leadership Pathway</h2></div><div class="body">
<ol class="pw"><li><a href="#step-1"><span class="pw-n">1</span><span class="pw-t">Camper</span><span class="pw-s">A week at camp</span></a></li><li><a href="#step-2"><span class="pw-n">2</span><span class="pw-t">SALT / CIT</span><span class="pw-s">Ages 14–16</span></a></li><li><a href="#step-3"><span class="pw-n">3</span><span class="pw-t">Cabin Leader</span><span class="pw-s">Junior → Head</span></a></li><li><a href="#step-4"><span class="pw-n">4</span><span class="pw-t">Intern</span><span class="pw-s">CBM National Internship</span></a></li><li><a href="#step-5"><span class="pw-n">5</span><span class="pw-t">Missionary Candidate</span><span class="pw-s">G.R.O.W. training</span></a></li><li><a href="#step-6"><span class="pw-n">6</span><span class="pw-t">Missionary / Leader</span><span class="pw-s">Lifelong growth</span></a></li></ol>
<p class="pw-note">Select any step to read more about it.</p>
</div></div></div>
<div class="s sw" id="pathway-detail"><div class="si">
<div class="sh"><span class="lb">Step by Step</span><h2>The Pathway in Detail</h2></div><div class="body">
<div class="tl">
<div class="tl-item" id="step-1"><div class="tl-dot"></div><div class="tl-body"><span class="lb">Step 1</span><h3>Camper</h3><p class="tl-lead">Leadership development often begins with a simple week at camp.</p>
<p>Campers are taught God's Word, encouraged by Christian role models, presented with the Gospel, and challenged to grow in their faith. For many, this becomes the foundation for future leadership opportunities.</p>
</div></div>
<div class="tl-item" id="step-2"><div class="tl-dot"></div><div class="tl-body"><span class="lb">Step 2</span><h3>SALT / CIT / Leadership-in-Training Programs</h3><p class="tl-lead">As teenagers mature, many camps provide opportunities to serve behind the scenes.</p>
<p>While these program names vary across the CBM family, they allow young people ages 14–16 to:</p>
<ul><li>Learn servant leadership</li><li>Assist with camp operations</li><li>Develop responsibility</li><li>Serve alongside experienced leaders</li><li>Grow in spiritual maturity</li></ul>
<p>These experiences help prepare them for greater responsibility as future leaders.</p>
</div></div>
<div class="tl-item" id="step-3"><div class="tl-dot"></div><div class="tl-body"><span class="lb">Step 3</span><h3>Cabin Leader &amp; Program Leadership</h3><p class="tl-lead">As young adults continue to develop, many begin serving directly with campers.</p>
<p>Leadership opportunities often progress through increasing levels of responsibility: Junior Cabin Leader, Senior Cabin Leader, and Head Cabin Leader. These roles provide opportunities to:</p>
<ul><li>Disciple younger campers</li><li>Mentor peers</li><li>Lead small groups</li><li>Assist with program leadership</li><li>Develop communication and leadership skills</li><li>Learn team leadership and accountability</li></ul>
<p>Many future missionaries and ministry leaders first discover a passion for ministry through these experiences.</p>
</div></div>
<div class="tl-item" id="step-4"><div class="tl-dot"></div><div class="tl-body"><span class="lb">Step 4</span><h3>CBM National Internship Program</h3><p class="tl-lead">For those seeking deeper ministry preparation.</p>
<p>The CBM Internship Program provides intentional discipleship, leadership development, ministry experience, and Bible education. Interns serve in multiple ministry environments while receiving mentorship and training designed to prepare them for future ministry opportunities.</p>
<a href="<?php echo home_url('/internship-program');?>" class="la">Learn More About the Internship Program</a>
</div></div>
<div class="tl-item" id="step-5"><div class="tl-dot"></div><div class="tl-body"><span class="lb">Step 5</span><h3>Missionary Preparation &amp; G.R.O.W.</h3><p class="tl-lead">As individuals sense God's call to vocational ministry, they enter a season of preparation.</p>
<p>Once accepted by the local CBM Board and sent by their local church, candidates participate in G.R.O.W. (CBM's missionary training), mentorship, and partnership and support development. G.R.O.W. serves as both missionary preparation and CBM orientation, helping future missionaries understand the ministry, mission, structure, philosophy, and expectations of service within the CBM family.</p>
<a href="#missionary-prep" class="la">See the Full Missionary Preparation Process</a>
<a href="<?php echo home_url('/missionary-pathway');?>" class="la">Explore the Missionary Pathway</a>
</div></div>
<div class="tl-item" id="step-6"><div class="tl-dot"></div><div class="tl-body"><span class="lb">Step 6</span><h3>Lifelong Leadership Development</h3><p class="tl-lead">Leadership development does not end when someone enters CBM.</p>
<p>CBM continues investing in missionaries, ministry leaders, directors, and staff through Member Care (mentoring relationships and access to resources), ministry training events and conferences, retreats with Bible teaching, and spiritual encouragement and fellowship. CBM's goal is to cultivate faithful servants who continue growing throughout their lives.</p>
<a href="#ongoing" class="la">Read About Ongoing Missionary Development</a>
</div></div>
</div>
</div></div></div>
<div class="s sl" id="roles"><div class="si">
<div class="sh"><span class="lb">Beyond the Pathway</span><h2>More Than Ministry Positions</h2></div><div class="body">
<p>CBM's leadership development model is about providing both experiential and intentional learning, equipping people to serve wherever God places them. Former campers, interns, and ministry participants now serve as:</p>
<ul class="chips"><li>Missionaries</li><li>Camp Directors</li><li>Pastors</li><li>Youth Leaders</li><li>Teachers</li><li>Business Owners</li><li>Church Volunteers</li><li>Parents and Grandparents</li><li>Community Leaders</li></ul>
<p>CBM celebrates every opportunity to help people grow into faithful followers of Christ who influence others for His glory.</p>
</div></div></div>
<div class="s sw" id="how"><div class="si">
<div class="sh"><span class="lb">How It Happens</span><h2>How Leadership Development Happens</h2></div><div class="body">
<p>Throughout the CBM family, leadership development is strengthened through:</p>
<div class="cards"><div class="card"><h3>Biblical Teaching</h3><p>Grounding leaders in God's Word.</p></div><div class="card"><h3>Mentoring Relationships</h3><p>Learning from experienced Christian leaders.</p></div><div class="card"><h3>Real Ministry Experience</h3><p>Developing skills through hands-on service.</p></div><div class="card"><h3>Spiritual Formation</h3><p>Growing in Christlike character.</p></div><div class="card"><h3>Responsibility and Trust</h3><p>Providing opportunities for increasing levels of leadership.</p></div><div class="card"><h3>Community</h3><p>Learning and serving alongside other believers.</p></div></div>
</div></div></div>
<div class="partband"><div class="si"><span>Missionary &amp; Ministry Training</span></div></div>
<div class="s sl" id="missionary-training"><div class="si">
<div class="sh"><span class="lb">Preparing Gospel Workers</span><h2>Equipping Gospel Workers for Faithful Service</h2></div><div class="body">
<p>Children's Bible Ministries believes that effective ministry is strengthened through intentional preparation, biblical training, practical experience, and ongoing discipleship.</p>
<p>Every missionary serving throughout the CBM family participates in a process designed to help them grow spiritually, develop ministry skills, strengthen leadership abilities, and prepare for long-term Gospel service. No matter where they serve long-term, CBM missionaries share a common foundation of training and preparation, and a connection to the global CBM family.</p>
<h3>A Commitment to Preparation</h3>
<p>For nearly a century, CBM has been committed to preparing Gospel workers who are equipped to teach God's Word, disciple others, and serve faithfully wherever God calls them. Missionary training within CBM is designed to cultivate:</p>
<ul><li>Relationships with missionaries and ministry leaders</li><li>Ministry effectiveness</li><li>Leadership development</li><li>Personal discipleship</li><li>Understanding of the support-raising model and readiness to begin or continue</li></ul>
<p>This preparation helps ensure that those serving throughout the CBM family are equipped for both the opportunities and responsibilities of ministry.</p>
</div></div></div>
<div class="s sw" id="missionary-prep"><div class="si">
<div class="sh"><span class="lb">The Process</span><h2>The Missionary Preparation Process</h2></div><div class="body">
<p>While each ministry location has unique opportunities and needs, CBM missionaries share a common pathway of preparation.</p>
<ol class="steps" style="counter-reset:steps 0"><li><strong>Local Church Affirmation</strong>The missionary journey often begins when a local church recognizes and affirms God's work in an individual's life. Church partnership and accountability remain central throughout the missionary process.</li><li><strong>CBM Board Acceptance</strong>Prospective missionaries are evaluated by local ministry leadership and boards to determine readiness for missionary service within the CBM family.</li><li><strong>G.R.O.W. Training</strong>A key component of missionary preparation is participation in G.R.O.W. This intensive week-long experience serves as both CBM's missionary training program and official organizational orientation for future missionaries. Participants gain a deeper understanding of:<ul><li>The biblical foundations of missionary service</li><li>CBM's mission, history, and ministry philosophy</li><li>The structure of the CBM family</li><li>Support development and missionary partnership</li><li>Leadership and conflict management principles</li><li>Expectations for missionary life and service</li></ul></li></ol>
<p>For many participants, G.R.O.W. serves as the bridge between sensing God's call and preparing for active ministry service within the CBM family. In addition to training and instruction, participants build relationships with ministry leaders, missionaries, and fellow candidates while gaining a clearer understanding of how God may use them in future ministry.</p>
<div class="glance"><h3>G.R.O.W. at a Glance</h3><dl><dt>Length</dt><dd>One Week</dd><dt>Who Attends</dt><dd><ul><li>Missionary Candidates</li><li>Future Ministry Leaders</li><li>Individuals Exploring Vocational Ministry</li></ul></dd><dt>Purpose</dt><dd><ul><li>Orientation</li><li>Training</li><li>Discipleship</li><li>Leadership Development</li><li>Missionary Preparation</li></ul></dd><dt>Location</dt><dd>Missionary &amp; Intern Training Center<br>Townsend, Tennessee</dd></dl></div>
<ol class="steps" style="counter-reset:steps 3"><li><strong>Pre-Field Missionary Status</strong>Individuals who are accepted by their local ministry board and successfully complete G.R.O.W. become pre-field missionaries. At this stage, they begin developing the prayer and financial support necessary for long-term ministry service. Pre-field missionaries continue receiving mentoring, encouragement, and ministry preparation as they build their support team.</li><li><strong>Full-Time Ministry Service</strong>As support develops, missionaries transition into active ministry roles throughout the CBM family. Many CBM ministry locations welcome missionaries into full-time service once they have reached substantial progress toward their support goals, allowing them to continue building their support team while actively serving in ministry. Because local ministry locations maintain responsibility for staffing decisions and housing policies, specific practices may vary by location.</li></ol>
</div></div></div>
<div class="s sl" id="other-training"><div class="si">
<div class="sh"><span class="lb">Training for Every Role</span><h2>Internship, Staff &amp; Volunteer Training</h2></div><div class="body">
<div class="cards cards-2"><div class="card"><h3>Internship Training</h3><p>CBM interns receive Bible education, leadership development, ministry experience, and discipleship throughout their internship journey, through:</p><ul><li>Bible classes</li><li>Ministry experience</li><li>Leadership development</li><li>Bryan Certificate</li></ul><a href="<?php echo home_url('/internship-program');?>" class="la">Learn More About the Internship Program</a></div><div class="card"><h3>Summer Staff &amp; Volunteer Training</h3><p>CBM locations provide training for seasonal staff members and volunteers serving throughout the year. Every CBM location is responsible for training its own seasonal staff, counselors, and volunteers according to local ministry needs and child safety requirements. Training may include:</p><ul><li>Orientation and ministry philosophy</li><li>Child protection and safety procedures</li><li>Emergency preparedness and procedures</li><li>Teaching Scripture and discipleship methods</li><li>Counseling campers</li><li>Camp operations and program-specific instruction</li></ul><a href="<?php echo home_url('/work-at-summer-camp');?>" class="la">Explore Summer &amp; Seasonal Staff Opportunities</a><a href="<?php echo home_url('/volunteer-opportunities');?>" class="la">Explore Volunteer Opportunities</a></div></div>
<p>Because ministry opportunities vary across the CBM family, seasonal training is typically conducted by individual ministry locations according to local needs and requirements.</p>
</div></div></div>
<div class="s sw" id="ongoing"><div class="si">
<div class="sh"><span class="lb">Never Finished Growing</span><h2>Ongoing Missionary Development</h2></div><div class="body">
<p>Training does not end when a missionary enters full-time service. Missionaries return periodically for refreshers and encouragement, and throughout their ministry journey continue growing through:</p>
<ul><li>Leadership development opportunities</li><li>Ministry conferences and retreats with Bible teaching</li><li>Specialized training events</li><li>Bible seminars</li><li>Mentoring relationships (Member Care)</li><li>Fellowship with other missionaries</li><li>Continuing education opportunities</li></ul>
<p>This commitment to lifelong learning helps strengthen both individual missionaries and the ministry as a whole.</p>
</div></div></div>
<div class="partband"><div class="si"><span>The Training Center</span></div></div>
<div class="s sl" id="training-center"><div class="si">
<div class="sh"><span class="lb">The Missionary &amp; Intern Training Center</span><h2>The Place Where Leaders Are Equipped</h2></div><div class="body">
<p>The Missionary &amp; Intern Training Center serves as the heart of missionary preparation, leadership development, and ministry training within the CBM family. Located at the Global Headquarters of Children's Bible Ministries in Townsend, Tennessee, it exists to equip future missionaries, strengthen current ministry leaders, and prepare Gospel workers for faithful service in the United States and around the world.</p>
<p>From interns discerning God's call to missionaries preparing for the field, the Training Center provides a dedicated space where biblical instruction, ministry experience, discipleship, and spiritual growth come together.</p>
<h3>More Than a Building</h3>
<p>The Training Center is not simply a facility. It is a ministry investment—a place where future Gospel workers are equipped, missionaries are strengthened, leaders are encouraged, and ministry vision is cultivated. Every classroom session, prayer gathering, Bible seminar, and training event contributes to a larger purpose:</p>
<p class="statement">Teaching God's Word to children and youth by preparing those who will serve them.</p>
</div></div></div>
<div class="s sw" id="history"><div class="si">
<div class="sh"><span class="lb">Our Story</span><h2>A Place Decades in the Making</h2></div><div class="body">
<p>For many years, Children's Bible Ministries recognized the need for a dedicated training environment where missionaries, interns, and ministry leaders could be equipped for long-term service. As the ministry expanded, so did the need for intentional leadership development and missionary preparation.</p>
<ol class="miles"><li><span class="yr">2021</span><p>God provided the opportunity to acquire 48 buildable acres adjacent to CBM's Global Headquarters. The property included a lodge, staff cottage, and the buildable land necessary for future ministry development.</p></li><li><span class="yr">2022</span><p>Through the partnership of Christians for Worldwide Evangelism (CWE) and faithful ministry supporters, construction began on the Missionary &amp; Intern Training Center.</p></li><li><span class="yr">April 2023</span><p>The facility was completed and dedicated to the Lord. Today, it serves as a year-round hub for training, discipleship, worship, prayer, and ministry development.</p></li></ol>
<a href="<?php echo home_url('/capital-campaign');?>" class="la">Learn More About the Property Story</a>
</div></div></div>
<div class="s sl" id="who"><div class="si">
<div class="sh"><span class="lb">Who Is Trained Here</span><h2>Who Is Trained Here?</h2></div><div class="body">
<p>The Training Center serves a wide variety of ministry leaders and future Gospel workers.</p>
<div class="cards"><div class="card"><h3>Missionary Candidates</h3><p>Individuals preparing for full-time missionary service with CBM receive biblical, practical, and ministry-specific training before entering the field, including G.R.O.W. Since the opening of the Training Center, dozens of missionary candidates have completed training and entered full-time ministry service.</p></div><div class="card"><h3>Internship Participants</h3><p>CBM interns receive Bible education, leadership development, ministry experience, and discipleship throughout their internship journey.</p></div><div class="card"><h3>Current Missionaries</h3><p>Missionaries return regularly for continued learning, encouragement, leadership development, fellowship, and spiritual renewal.</p></div><div class="card"><h3>Ministry Directors &amp; Leaders</h3><p>The Training Center hosts gatherings designed to strengthen and equip leaders serving throughout the CBM family.</p></div><div class="card"><h3>Church Partners</h3><p>Pastors, ministry leaders, and church partners occasionally participate in training events, seminars, conferences, and ministry development opportunities.</p></div></div>
</div></div></div>
<div class="s sw" id="what"><div class="si">
<div class="sh"><span class="lb">What Happens Here</span><h2>What Happens at the Training Center</h2></div><div class="body">
<div class="cards"><div class="card"><h3>Missionary Preparation</h3><p>Biblical foundations, ministry philosophy, practical ministry skills, support development, and field readiness.</p></div><div class="card"><h3>Leadership Development</h3><p>Training designed to strengthen current and future ministry leaders.</p></div><div class="card"><h3>Internship Education</h3><p>Classroom learning combined with hands-on ministry experience.</p></div><div class="card"><h3>Bible Seminars &amp; Studies</h3><p>Specialized teaching opportunities designed to deepen biblical understanding and ministry effectiveness.</p></div><div class="card"><h3>Prayer Gatherings</h3><p>Dedicated times of prayer for missionaries, ministry locations, churches, and future Gospel workers.</p></div><div class="card"><h3>Worship &amp; Fellowship</h3><p>Gatherings that encourage spiritual growth, unity, and mutual encouragement among ministry leaders and participants.</p></div></div>
</div></div></div>
<div class="s sl" id="impact"><div class="si">
<div class="sh"><span class="lb">Impact Since Opening</span><h2>Impact Since Opening in 2023</h2></div><div class="body">
<p>Since opening in 2023, the Training Center has already been used to support:</p>
<div class="cards"><div class="card"><h3>Missionary Training</h3><p>Preparing future Gospel workers for service.</p></div><div class="card"><h3>Intern Development</h3><p>Equipping young adults for ministry leadership.</p></div><div class="card"><h3>Director Training</h3><p>Strengthening leaders serving throughout the CBM family.</p></div><div class="card"><h3>Bible Conferences &amp; Seminars</h3><p>Providing biblical instruction and ministry development opportunities.</p></div><div class="card"><h3>Missionary Fellowship &amp; Encouragement</h3><p>Creating opportunities for connection, prayer, and renewal.</p></div><div class="card"><h3>Worship Gatherings</h3><p>Bringing together missionaries, interns, volunteers, and ministry partners around God's Word.</p></div></div>
</div></div></div>
<div class="s sw" id="future"><div class="si">
<div class="sh"><span class="lb">Looking Ahead</span><h2>Looking Toward the Future</h2></div><div class="body">
<p>The Missionary &amp; Intern Training Center represents only the first phase of development on the Training Center property. Future plans may include:</p>
<div class="cards cards-2"><div class="card"><h3>Additional Missionary Housing</h3><p>Providing space for interns, missionary candidates, and ministry leaders.</p></div><div class="card"><h3>Expanded Classroom Space</h3><p>Increasing training capacity.</p></div><div class="card"><h3>Outdoor Team-Building Areas</h3><p>Creating opportunities for leadership development and community building.</p></div><div class="card"><h3>Additional Ministry Facilities</h3><p>Supporting future training and discipleship initiatives.</p></div></div>
<p class="statement">The vision is not simply to build facilities. The vision is to prepare future generations of Gospel workers.</p>
<div class="callout"><h3>Help Equip Future Gospel Workers</h3><p>The Training Center exists because faithful churches, donors, volunteers, and ministry partners invested in a vision larger than a building. Every gift given toward the Training Center Property helps strengthen missionary preparation, leadership development, and future ministry impact.</p><a href="<?php echo home_url('/capital-campaign');?>" class="la">Learn About the Capital Campaign</a><a href="<?php echo home_url('/capital-campaign');?>" class="la">Support the Training Center Property Campaign</a></div>
</div></div></div>
<div class="s sl" id="why"><div class="si">
<div class="sh"><span class="lb">Why It Matters</span><h2>Why Training Matters</h2></div><div class="body">
<p>Children's Bible Ministries believes that effective ministry is the outflow of intentional preparation. Faithful ministry requires:</p>
<ul class="chips"><li>Biblical grounding</li><li>Spiritual maturity</li><li>Practical ministry skills</li><li>Mentorship</li><li>Accountability</li><li>Ongoing growth</li></ul>
<p>Future Gospel workers deserve quality training and support. The children and youth they will serve deserve well-equipped leaders. The churches that send them deserve confidence in their preparation. And the Gospel deserves our very best efforts.</p>
<p class="statement">Every child taught. Every camper discipled. Every church encouraged. Every missionary deployed. Each represents an opportunity to faithfully steward the Gospel message.</p>
<p>Intentional preparation helps ensure that missionaries and ministry leaders are equipped to serve with wisdom, effectiveness, humility, and biblical conviction. Training is not simply preparation for ministry. It is an investment in the people God will use to impact future generations.</p>
</div></div></div>
<div class="s sd" id="invest"><div class="si">
<div class="sh"><span class="lb">Multiplying Leaders</span><h2>Investing in Future Leaders</h2></div><div class="body">
<p>Every leadership opportunity represents an investment in future ministry.</p>
<ul class="chain"><li>Today's camper may become tomorrow's cabin leader.</li><li>Today's cabin leader may become tomorrow's intern.</li><li>Today's intern may become tomorrow's missionary.</li><li>Today's missionary may become tomorrow's ministry leader.</li></ul>
<p>By investing in leadership development, CBM is investing in the future of Gospel ministry.</p>
</div></div></div>
<div class="s sw" id="related"><div class="si"><div class="sh"><span class="lb">Keep Exploring</span><h2>Related Resources</h2></div><div class="body"><ul class="rel"><li><a href="<?php echo home_url('/internship-program');?>" class="la">Internship Program</a></li><li><a href="<?php echo home_url('/missionary-pathway');?>" class="la">Missionary Pathway</a></li><li><a href="<?php echo home_url('/the-missionary-call');?>" class="la">The Missionary Call</a></li><li><a href="<?php echo home_url('/ministry-camp-staff-training');?>" class="la">Ministry &amp; Camp Staff Training</a></li><li><a href="<?php echo home_url('/capital-campaign');?>" class="la">Capital Campaign</a></li><li><a href="<?php echo home_url('/stories-of-impact');?>" class="la">Stories of Impact</a></li><li><a href="<?php echo home_url('/prayer-center');?>" class="la">Prayer Center</a></li></ul></div></div></div>

<div class="cta"><h2>Could God Be Developing You for Something More?</h2><p>Whether you are a student, parent, church leader, volunteer, intern, or missionary candidate, leadership development begins with a willingness to grow and serve. We would love to help you explore the opportunities available through Children's Bible Ministries.</p>
<div class="br">
<a href="<?php echo home_url('/internship-program');?>" class="btn">Explore the Internship Program</a>
<a href="<?php echo home_url('/missionary-pathway');?>" class="btng">Explore the Missionary Pathway</a>
<a href="<?php echo home_url('/ministry-opportunities');?>" class="btn">View Current Opportunities</a>
<a href="<?php echo home_url('/contact');?>" class="btn">Contact Us</a>
</div></div>

<footer class="ft"><div class="ft-i"><p>&copy; <?php echo date('Y');?> Children's Bible Ministries, Inc. &bull; <a href="<?php echo home_url('/financial-stewardship');?>">Financial Stewardship</a> &bull; <a href="<?php echo home_url('/child-protection-safety');?>">Child Protection Policy</a></p></div></footer>

</div><?php wp_footer();?></body></html>
