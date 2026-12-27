<section class="band contact" id="contact">
        <div class="wrap">
          <div>
            <h2>Start a conversation</h2>
            <p class="lede">
              Tell us what you are working on. We will reply with next steps,
              questions and an honest view of what it would take.
            </p>
            <ul class="mails">
              <li>
                <small>General inquiries</small
                ><a href="mailto:info@fulltimberstack.dev"
                  >info@fulltimberstack.dev</a
                >
              </li>
              <li>
                <small>Brian Timberlake, founder</small
                ><a href="mailto:briant@fulltimberstack.dev"
                  >briant@fulltimberstack.dev</a
                >
              </li>
              <li>
                <small>Website</small
                ><a href="https://fulltimberstack.dev">fulltimberstack.dev</a>
              </li>
            </ul>
          </div>
          <form id="f" novalidate>
            <div>
              <label for="nm">Your name</label
              ><input id="nm" name="nm" autocomplete="name" required />
            </div>
            <div>
              <label for="em">Email</label
              ><input
                id="em"
                name="em"
                type="email"
                autocomplete="email"
                required
              />
            </div>
            <div>
              <label for="co">Company</label
              ><input id="co" name="co" autocomplete="organization" />
            </div>
            <div>
              <label for="sv">I'm interested in</label>
              <select id="sv" name="sv">
                <option>Custom software development</option>
                <option>AI automation</option>
                <option>PeopleSoft and enterprise consulting</option>
                <option>Cloud applications and SaaS</option>
                <option>Training and ebooks</option>
                <option>Something else</option>
              </select>
            </div>
            <div class="full">
              <label for="msg">About your project</label
              ><textarea
                id="msg"
                name="msg"
                required
                placeholder="What do you want to build or improve? Any timeline or budget in mind?"
              ></textarea>
            </div>
            <p class="err full" id="er" role="alert"></p>
            <div class="full">
              <button class="btn pri" type="submit">Prepare my message</button>
            </div>
            <div id="done" aria-live="polite">
              <p>
                Your message is ready. Open it in your email app to send it to
                info@fulltimberstack.dev, or copy it and paste it into any
                email.
              </p>
              <div class="row">
                <a
                  class="btn pri"
                  id="mlink"
                  href="mailto:info@fulltimberstack.dev"
                  >Open in email</a
                ><button class="btn sec" type="button" id="cp">
                  Copy message
                </button>
              </div>
            </div>
          </form>
        </div>
      </section>