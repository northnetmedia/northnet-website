-- Initial content. Safe to re-run (INSERT IGNORE on unique keys / guarded inserts).
SET NAMES utf8mb4;

-- ---------------------------------------------------------------------------
-- Testimonials (carried over verbatim from the current northnetmedia.com homepage)
-- ---------------------------------------------------------------------------
INSERT INTO testimonials (headline, quote, author, organization, sector, featured, sort_order)
SELECT * FROM (
  SELECT 'Top-notch services' AS headline, 'I highly recommend Northnet Media for anyone in need of top-notch web design, development, SEO, and support services. Their combination of creativity, expertise, and dedication to client satisfaction is unmatched. Northnet goes above and beyond to deliver exceptional results, and they have consistently delivered on time and within budget.' AS quote, 'Donna Takacs' AS author, 'Rizolve Partners' AS organization, 'Professional services' AS sector, 1 AS featured, 1 AS sort_order
  UNION ALL SELECT 'Over 15 years of partnership', 'The City of Brockville has had the privilege of working with Northnet media for well over 15 years! We have always received reliable and punctual service along with very professional competitive pricing within budgets. Fraser Hardy is steadfast and dependable. Very solution oriented, knowledgeable and patient to explain and train. Highly recommended!', 'Stephanie Dunbar', 'City of Brockville', 'Municipal', 1, 2
  UNION ALL SELECT 'A complete solution with tangible results', 'There are a lot of webpage development companies out there but Northnet Media is different. They provide a complete solution with tangible results for my business. Couple that with honesty, supreme customer service and a focus on results makes Northnet Media our default destination for all things digital marketing for my company.', 'Kevin Savoy', 'ByNan Business Solutions Inc.', 'Professional services', 1, 3
  UNION ALL SELECT 'Traffic increased thanks to their SEO program', 'Since then we called on Fraser and his team to create another new website for our sister company, ParkStor, and were once again very pleased with our working relationship with them and the finished site that is effective and attractive. Feedback on both sites is overwhelmingly positive and traffic to our websites has increased thanks to their SEO program.', 'Scott MacCrimmon', 'Hucks Marine & Resort', 'Tourism & hospitality', 1, 4
  UNION ALL SELECT 'Patient with complex issues', 'We have worked with Fraser and his team for many years now and we have always been happy. His team is knowledgeable and professional and the service is great. There is always someone there to answer a question or to help out if needed. Fraser is very patient when explaining more complex issues, which I really appreciate.', 'Shauna Perry', 'Lavallee Health Centre', 'Health', 1, 5
  UNION ALL SELECT 'Great company, great people', 'I have been working with Fraser and his team for over 15 years. We have had multiple websites built with them over the years and it has always been a smooth and easy process. They are responsive when needing support and always take the time to make sure that whatever request we make is completed in a timely manner. Great company, great people.', 'Caroline Brawley', '1000 Islands RV Centre, Happy Green Acres Campground, Canada Camping Club', 'Tourism & hospitality', 1, 6
  UNION ALL SELECT 'A decade of excellence', 'I''ve had the privilege of collaborating closely with the Northnet team for nearly a decade, and the experience has been nothing short of exceptional. Over the years, they have undertaken the design and launch of several websites for our companies, showcasing a level of professionalism, punctuality, and technical prowess that is truly commendable.', 'Chris Coville', 'Silva Scapes Inc.', 'Construction & trades', 0, 7
  UNION ALL SELECT 'Explained in language I could understand', 'The team at Northnet Media just completed my new website. Fraser and the team very knowledgeable and responsive to our business needs! They were super helpful and spoke to me in language that I could understand. They responded to my questions with tutorial videos that were very clear and easy to follow.', 'Junjun Yan', 'Traditional Chinese Acupuncture & Herbs Clinic', 'Health', 0, 8
  UNION ALL SELECT 'Thinking outside the box', 'Northnet Media took the time to understand the needs of our business and develop strategies to help with our Social Media and Online Advertising. Their team likes to think outside of the box to create unique display ads to help us reach customers and partners. We greatly appreciate their business.', 'Melissa Dick', 'Valley Eats', 'Hospitality', 0, 9
  UNION ALL SELECT 'Pleasure to work with', 'Whether we are looking for a new website, a webpage, or updates to our existing site, Northnet Media is willing to collaborate to make our vision happen, while being cost effective. Northnet Media is approachable, responsive and a pleasure to work with.', NULL, 'Township of Augusta', 'Municipal', 0, 10
  UNION ALL SELECT 'Great to work with', 'We used Northnet Media to build our new website and they were great to work with. Fraser is very knowledgeable and was very responsive to our requests. Would highly recommend Northnet Media.', 'Steve Martineau', 'Prescott Golf Club', 'Golf & recreation', 0, 11
  UNION ALL SELECT 'A great asset', 'The team at North Media have been a great asset to the development of our website. They listen and transform your business needs into a customized solution. Quick to respond and overall excellent customer service.', 'Cynthia Peters', 'Maison Maitland', 'Hospitality', 0, 12
  UNION ALL SELECT 'Now working on other projects for us', 'Fraser and his team has done an amazing job on our Hotel Website and is now working on other projects for us!', 'Brandy Gould', 'Rob Thompson Hotels', 'Tourism & hospitality', 0, 13
  UNION ALL SELECT 'Very professional', 'Fraser and all the staff @ Northnet Media are very professional and they did and always do a fantastic job for us for all our web design and hosting needs.', NULL, 'Ford Electric', 'Construction & trades', 0, 14
  UNION ALL SELECT 'Always easy to get in touch with', 'Fraser has done a fantastic job with our website and always easy to get in touch with.', 'Mike Ford', 'TRS Heating & Cooling ClimateCare Ltd.', 'Construction & trades', 0, 15
  UNION ALL SELECT 'Personal service', 'Fantastic company. Personal service and prompt replies. Highly recommend.', 'Matt Boyd', 'Modern Brock Group Realty', 'Real estate', 0, 16
  UNION ALL SELECT 'Professional and responsive', 'North Net Media was very Professional and responsive on all my inquires. Great team!', 'Brian Farmer', 'Sylvan Construction', 'Construction & trades', 0, 17
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM testimonials LIMIT 1);

-- ---------------------------------------------------------------------------
-- Case studies: DRAFTS ONLY. Outcomes must be confirmed before publishing.
-- ---------------------------------------------------------------------------
INSERT IGNORE INTO case_studies (slug, client_name, title, sector, summary, context, challenge, approach, solutions, results, relationship, services, quote, quote_author, status, sort_order) VALUES
('tackaberry-construction', 'G. Tackaberry & Sons Construction', 'Giving a regional construction leader a digital presence that matches its reputation', 'Construction & trades',
 '[DRAFT] A family-run Eastern Ontario construction company, operating since 1957, needed its online presence to reflect the scale and credibility it has earned over decades.',
 'G. Tackaberry & Sons Construction has served Eastern Ontario since 1957, with road building, asphalt paving, aggregate supply and excavation serving municipalities, contractors and homeowners.',
 '[DRAFT - confirm with team] Describe the business challenge: e.g. audiences (municipal, commercial, residential) needing different paths, visibility in search, and keeping information current.',
 '[DRAFT - confirm with team] Northnet began with research into the company''s digital presence, search visibility and opportunities before recommending priorities.',
 '[DRAFT - confirm with team] List the solutions implemented.',
 '[DRAFT - add verified outcomes only] e.g. improved credibility, easier management, enquiry quality. Do not publish unverified numbers.',
 '[DRAFT - confirm] Ongoing relationship details.',
 'Digital presence research, Website strategy, SEO', NULL, NULL, 'draft', 1),
('rizolve-partners', 'Rizolve Partners', 'Supporting a strategic advisory firm with web, SEO and ongoing support', 'Professional services',
 '[DRAFT] Rizolve Partners helps business owners plan growth and transition. Northnet supports their web design, development, SEO and ongoing support.',
 'Rizolve Partners is a business advisory firm supporting owners with planning, growth and exit strategy.',
 '[DRAFT - confirm with team] Describe the business challenge.',
 '[DRAFT - confirm with team] Describe Northnet''s strategic approach.',
 '[DRAFT - confirm with team] Solutions implemented (web design, development, SEO, support, content).',
 '[DRAFT - add verified outcomes only]',
 '[DRAFT - confirm] Ongoing relationship details.',
 'Website design & development, SEO, Ongoing support',
 'I highly recommend Northnet Media for anyone in need of top-notch web design, development, SEO, and support services. Northnet goes above and beyond to deliver exceptional results, and they have consistently delivered on time and within budget.',
 'Donna Takacs, Partner, Rizolve Partners', 'draft', 2),
('gravitate-travel', 'Gravitate Travel', 'Helping a travel company turn its website into a growth tool', 'Tourism & hospitality',
 '[DRAFT] Summary to be written with the Northnet team.',
 '[DRAFT - confirm with team] Client context.',
 '[DRAFT - confirm with team] Describe the business challenge.',
 '[DRAFT - confirm with team] Describe Northnet''s strategic approach.',
 '[DRAFT - confirm with team] Solutions implemented.',
 '[DRAFT - add verified outcomes only]',
 '[DRAFT - confirm] Ongoing relationship details.',
 NULL, NULL, NULL, 'draft', 3);

-- ---------------------------------------------------------------------------
-- Redirects: legacy WordPress pages -> new structure.
-- (Blog posts get their own redirects from scripts/import-wordpress.php.)
-- ---------------------------------------------------------------------------
INSERT IGNORE INTO redirects (source_path, target) VALUES
('/blog', '/insights'),
('/feed', '/insights/feed.xml'),
('/contact-us', '/contact'),
('/contact-us-thank-you', '/contact'),
('/the-web-team', '/about'),
('/the-web-team/our-team', '/about#team'),
('/the-web-team/why-choose-northnet-media', '/about'),
('/meet-your-team', '/about#team'),
('/careers', '/about#careers'),
('/privacy-policy', '/privacy'),
('/terms-and-conditions', '/terms'),
('/grow-your-business-online', '/how-we-help'),
('/discovery', '/business-modernization-advisory'),
('/discovery-test', '/business-modernization-advisory'),
('/website-design', '/websites-digital-growth'),
('/web-development', '/websites-digital-growth'),
('/wordpress-websites', '/websites-digital-growth'),
('/ecommerce-websites', '/websites-digital-growth'),
('/sales-funnel-landing-pages', '/websites-digital-growth'),
('/digital-marketing', '/websites-digital-growth'),
('/online-advertising', '/websites-digital-growth'),
('/blog-writing', '/websites-digital-growth'),
('/social-media-management', '/websites-digital-growth'),
('/social-media-packages', '/websites-digital-growth'),
('/email-marketing', '/websites-digital-growth'),
('/seo-maintenance', '/websites-digital-growth'),
('/search-engine-optimization-plans', '/websites-digital-growth'),
('/supercharge-your-growth-with-digital-marketing-solutions', '/websites-digital-growth'),
('/10-tips-for-driving-traffic-to-your-website-today', '/websites-digital-growth'),
('/digital-marketing-demo', '/websites-digital-growth'),
('/get-an-seo-site-audit', '/websites-digital-growth'),
('/seo-audit-process', '/websites-digital-growth'),
('/get-a-comprehensive-seo-audit-report', '/websites-digital-growth'),
('/seo-checkup', '/websites-digital-growth'),
('/ai-powered-website-audit', '/websites-digital-growth'),
('/audit-report', '/websites-digital-growth'),
('/hosting-and-maintenance', '/ongoing-optimization-support'),
('/website-maintenance-plans', '/ongoing-optimization-support'),
('/support-and-update-plans', '/ongoing-optimization-support'),
('/wordpress-support-content-updates', '/ongoing-optimization-support'),
('/wordpress-update-plans-keep-your-website-current', '/ongoing-optimization-support'),
('/hosting-and-email', '/ongoing-optimization-support'),
('/hosting-charges-explained', '/ongoing-optimization-support'),
('/how-we-can-support-you', '/ongoing-optimization-support'),
('/ai-chatbot', '/ai-automation-productivity'),
('/ai-video', '/ai-automation-productivity'),
('/wellness-chat-example', '/ai-automation-productivity'),
('/unlock-business-efficiency-with-ai-tools-for-business', '/ai-automation-productivity'),
('/support/submit-ticket', '/support'),
('/support/member-portal', '/support'),
('/my-account', '/support'),
('/my-account/client-onboarding', '/support'),
('/digital-marketing-onboarding', '/support'),
('/category/seo', '/insights?topic=seo-search'),
('/category/web-design', '/insights?topic=websites'),
('/category/online-marketing', '/insights?topic=digital-marketing'),
('/category/ai', '/insights?topic=ai-automation');
