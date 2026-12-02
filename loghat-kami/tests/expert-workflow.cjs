const {chromium}=require(process.env.LK_PLAYWRIGHT);
const assert=require('node:assert/strict');
const path=require('node:path');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 try {
  const page=await browser.newPage({viewport:{width:1440,height:1050}}),errors=[];
  page.on('pageerror',e=>errors.push(e.message));
  const root='http://127.0.0.1:8017/';
  const submit=async name=>Promise.all([page.waitForNavigation({waitUntil:'domcontentloaded'}),page.getByRole('button',{name,exact:true}).click()]);
  await page.goto(root+'expert.php');assert.match(page.url(),/expert-login.php/);
  await page.locator('[name=email]').fill('expert@test.invalid');
  await page.locator('[name=password]').fill(process.env.LK_TEST_PASSWORD);
  await page.locator('#login-form button[type=submit]').click();await page.waitForURL('**/expert.php');
  assert.equal(await page.locator('.metric.total strong').textContent(),'14');
  await page.screenshot({path:path.join(process.env.LK_QA_OUTPUT,'dashboard.png'),fullPage:true});
  for(const view of ['submissions','screening','corpus','categories','reports','users','settings']){
   const r=await page.goto(root+'expert.php?view='+view);assert.equal(r.status(),200,view);assert.equal(await page.locator('h1').count(),1,view);
  }
  await page.goto(root+'expert.php?view=submissions');
  assert.equal(await page.locator('tbody tr').count(),10);
  await page.getByRole('link',{name:'Next →',exact:true}).click();assert.equal(await page.locator('tbody tr').count(),4);
  await page.locator('[name=q]').fill('Fixture word 14');await submit('Filter');assert.equal(await page.locator('tbody tr').count(),1);
  await page.locator('tbody .table-action').click();
  await page.locator('textarea[name=reason]').fill('Draft persists across reload.');
  await submit('Save draft');await page.locator('.flash.success').waitFor();
  await page.reload();assert.equal(await page.locator('[name=reason]').inputValue(),'Draft persists across reload.');
  await page.locator('.correction-fields summary').click();
  await page.locator('[name=contextual_meaning]').fill('Corrected test meaning.');
  await submit('Submit review');await page.locator('.flash.success').waitFor();
  assert.match(await page.locator('.submission-meta').textContent(),/Approved/);
  await page.screenshot({path:path.join(process.env.LK_QA_OUTPUT,'review.png'),fullPage:true});
  await page.goto(root+'expert.php?view=corpus');assert.equal(await page.locator('tbody tr').count(),1);assert.match(await page.locator('tbody').textContent(),/Corrected test meaning/);
  const csv=await page.request.get(root+'expert.php?view=export&kind=corpus');assert.match(await csv.text(),/Corrected test meaning/);
  await page.goto(root+'expert.php?view=review&entry=13');
  await page.locator('[name=decision][value=clarification]').check();await page.locator('[name=reason]').fill('Please clarify local usage.');await submit('Submit review');await page.locator('.flash.success').waitFor();assert.match(await page.locator('.submission-meta').textContent(),/Needs clarification/);
  await page.goto(root+'expert.php?view=review&entry=12');
  await page.locator('[name=decision][value=rejected]').check();await page.locator('[name=reason]').fill('Rejected fixture for testing.');await submit('Submit review');await page.locator('.flash.success').waitFor();
  // A stale reviewer cannot overwrite a later decision.
  await page.locator('[name=reason]').fill('Stale test decision.');await page.locator('input[name=expected_review_id]').evaluate(el=>el.value='0');await submit('Submit review');await page.locator('.flash.error').waitFor();assert.match(await page.locator('.flash.error').textContent(),/Another review/);
  await page.goto(root+'expert.php?view=categories');await page.getByRole('button',{name:'+ Add category',exact:true}).click();
  await page.locator('dialog [name=name]').fill('Test Category');await page.locator('dialog [name=description]').fill('Temporary QA category.');await submit('Save category');await page.locator('.flash.success').waitFor();
  assert.match(await page.locator('tbody').textContent(),/Test Category/);
  await page.getByRole('link',{name:'Edit Test Category',exact:true}).click();await page.locator('dialog [name=name]').fill('Renamed Category');await submit('Save category');await page.locator('.flash.success').waitFor();
  page.once('dialog',d=>d.accept());await submit('Delete Renamed Category');await page.locator('.flash.success').waitFor();assert.doesNotMatch(await page.locator('tbody').textContent(),/Renamed Category/);
  // Referenced categories cannot be deleted.
  page.once('dialog',d=>d.accept());await submit('Delete Noun');await page.locator('.flash.error').waitFor();assert.match(await page.locator('.flash.error').textContent(),/used by submissions/);
  const invalid=await page.request.post(root+'expert.php?view=categories',{form:{action:'save_category',name:'CSRF bypass',description:'Must not save',icon:'box',active:'1',csrf:'invalid'}});assert.doesNotMatch(await invalid.text(),/<strong>CSRF bypass/);
  await page.goto(root+'expert.php?view=reports');assert.equal(await page.locator('.metric.approved strong').textContent(),'1');assert.equal(await page.locator('.metric.rejected strong').textContent(),'1');assert.equal(await page.locator('.metric.clarification strong').textContent(),'1');
  await page.locator('[name=from]').fill('2000-01-01');await page.locator('[name=to]').fill('2000-01-02');await submit('Apply dates');assert.equal(await page.locator('.metric.total strong').textContent(),'0');
  await page.goto(root+'expert.php?view=settings');await page.locator('[name=full_name]').fill('Updated Test Expert');await page.locator('#settings-form [name=current_password]').fill(process.env.LK_TEST_PASSWORD);await submit('Save profile');await page.locator('.flash.success').waitFor();assert.match(await page.locator('.profile-pill').textContent(),/Updated Test Expert/);
  await page.setViewportSize({width:390,height:844});await page.goto(root+'expert.php');assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),true);await page.locator('.menu-toggle').click();assert.match(await page.locator('body').getAttribute('class'),/nav-open/);await page.screenshot({path:path.join(process.env.LK_QA_OUTPUT,'mobile.png'),fullPage:true});
  await page.getByRole('button',{name:'Log out',exact:true}).click();await page.waitForURL('**/expert-login.php');
  const anon=await browser.newContext();const response=await anon.request.get(root+'expert.php?view=export');assert.match(response.url(),/expert-login.php/);await anon.close();
  assert.deepEqual(errors,[]);
  console.log('PASS: expert login, all pages, pagination, filters, draft persistence, corrections, approval/publication, clarification, rejection, stale-review protection, categories CRUD, referenced-category protection, CSRF, date reports, CSV, profile update, mobile navigation, logout and guest access.');
 } finally {await browser.close();}
})().catch(e=>{console.error(e);process.exit(1)});
