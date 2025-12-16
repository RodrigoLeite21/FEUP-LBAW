--
-- Schema selection
--
-- This script can be executed directly in psql/pgAdmin, or from PHP/Laravel.
-- It reads the session setting `app.schema` to decide which schema to target.
--  * If `app.schema` is set (e.g. in Laravel with DB::statement('SET app.schema TO ?')),
--    that schema will be used.
--  * If not set, it falls back to the default schema name "lbaw2515".
--

--
-- Schema (re)creation
-- The DO block is needed because identifiers (schema names) cannot be parameterized.
--
DO $do$
DECLARE
  s text := COALESCE(current_setting('app.schema', true), 'lbaw2515');
BEGIN
  -- identifiers require dynamic SQL
  EXECUTE format('DROP SCHEMA IF EXISTS %I CASCADE', s);
  EXECUTE format('CREATE SCHEMA IF NOT EXISTS %I', s);

  -- set search_path for the rest of the script
  PERFORM set_config('search_path', format('%I, public', s), false);
END
$do$ LANGUAGE plpgsql;

--
-- Drop tables.
--
DROP TABLE IF EXISTS notifications_manager_responses;
DROP TABLE IF EXISTS notifications_campaign_status;
DROP TABLE IF EXISTS notifications_bans;
DROP TABLE IF EXISTS notifications_campaign_deletions;
DROP TABLE IF EXISTS notifications_manager_changes;
DROP TABLE IF EXISTS notifications_manager_requests;
DROP TABLE IF EXISTS notifications_reports;
DROP TABLE IF EXISTS notifications_updates;
DROP TABLE IF EXISTS notifications_contributions;
DROP TABLE IF EXISTS notifications_comments;
DROP TABLE IF EXISTS notifications;

DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS follows;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS contributions;
DROP TABLE IF EXISTS refunds;

DROP TABLE IF EXISTS campaign_media;
DROP TABLE IF EXISTS campaign_updates;
DROP TABLE IF EXISTS campaign_managers;
DROP TABLE IF EXISTS campaigns;
DROP TABLE IF EXISTS categories;

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS media;
DROP TYPE IF EXISTS campaign_status;
DROP TYPE IF EXISTS report_status;

--
-- Create Types.
--
CREATE TYPE campaign_status AS ENUM ('active', 'suspended', 'canceled', 'completed');
CREATE TYPE report_status AS ENUM ('pending', 'reviewed', 'dismissed');

--
-- Create tables.
--
CREATE TABLE media (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    is_video BOOLEAN,
    relative_path TEXT NOT NULL,
    uploaded_at DATE DEFAULT NOW() NOT NULL
);

CREATE TABLE users (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name TEXT NOT NULL,
    username TEXT UNIQUE NOT NULL,
    email TEXT UNIQUE NOT NULL,
    hashed_password TEXT NOT NULL,
    profile_picture INT REFERENCES media (id) ON UPDATE CASCADE ON DELETE CASCADE,
    is_admin BOOLEAN NOT NULL DEFAULT FALSE,
    is_banned BOOLEAN NOT NULL DEFAULT FALSE,
    is_deleted BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATE DEFAULT NOW() NOT NULL,
    remember_token TEXT
);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE campaigns (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    creator_id INT REFERENCES users (id) ON DELETE RESTRICT,
    category_id INT REFERENCES categories (id) ON DELETE SET NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    goal_amount NUMERIC(12, 2) NOT NULL CHECK (goal_amount > 0),
    raised_amount NUMERIC(12, 2) NOT NULL DEFAULT 0 CHECK (raised_amount >= 0 AND raised_amount <= goal_amount),
    deadline DATE NOT NULL,
    status campaign_status NOT NULL DEFAULT 'active',
    created_at DATE NOT NULL DEFAULT NOW(),
    updated_at DATE,
    is_deleted BOOLEAN NOT NULL DEFAULT FALSE,
    CHECK (deadline > created_at)
);

CREATE TABLE campaign_managers (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    campaign_id INT REFERENCES campaigns (id) ON UPDATE CASCADE ON DELETE CASCADE,
    user_id INT REFERENCES users (id) ON UPDATE CASCADE ON DELETE CASCADE,
    is_creator BOOLEAN DEFAULT FALSE,
    UNIQUE (campaign_id, user_id)
);

CREATE TABLE campaign_updates (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE,
    manager_id INT REFERENCES campaign_managers (id) ON DELETE SET NULL,
    message TEXT NOT NULL,
    created_at DATE NOT NULL DEFAULT NOW()
);

CREATE TABLE campaign_media (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON UPDATE CASCADE ON DELETE CASCADE,
    media_id INT UNIQUE NOT NULL REFERENCES media (id) ON UPDATE CASCADE ON DELETE CASCADE,
    display_order INT DEFAULT 0 CHECK (display_order >= 0)
);

CREATE TABLE contributions (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE,
    user_id INT REFERENCES users (id) ON DELETE SET NULL,
    amount NUMERIC(12, 2) NOT NULL CHECK (amount > 0),
    is_anonymous BOOLEAN NOT NULL DEFAULT FALSE,
    is_invalid BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATE NOT NULL DEFAULT NOW()
);

CREATE TABLE refunds (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    refund_amount NUMERIC(12, 2) NOT NULL CHECK (refund_amount > 0),
    user_id INT REFERENCES users (id) ON DELETE SET NULL,
    contribution_id INT NOT NULL REFERENCES contributions (id),
    created_at DATE NOT NULL DEFAULT NOW()
);

CREATE TABLE comments (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE,
    user_id INT REFERENCES users (id) ON DELETE SET NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP
);

CREATE TABLE follows (
    user_id INT NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE,
    PRIMARY KEY (user_id, campaign_id)
);

CREATE TABLE favorites (
    user_id INT NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE,
    PRIMARY KEY (user_id, campaign_id)
);

CREATE TABLE reports (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    reporter_id INT REFERENCES users (id) ON DELETE SET NULL,
    reported_campaign_id INT REFERENCES campaigns (id) ON DELETE CASCADE,
    reported_comment_id INT REFERENCES comments (id) ON DELETE CASCADE,
    reason TEXT,
    status report_status NOT NULL DEFAULT 'pending',
    created_at DATE NOT NULL DEFAULT NOW(),
    CONSTRAINT one_target CHECK (
        (
            reported_campaign_id IS NOT NULL
            AND reported_comment_id IS NULL
        )
        OR (
            reported_campaign_id IS NULL
            AND reported_comment_id IS NOT NULL
        )
    )
);

CREATE TABLE notifications (
    id INTEGER PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    user_id INT NOT NULL REFERENCES users (id) ON DELETE CASCADE,
    message TEXT NOT NULL,
    is_read BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE notifications_comments (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    comment_id INT NOT NULL REFERENCES comments (id) ON DELETE CASCADE
);

CREATE TABLE notifications_contributions (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    contribution_id INT NOT NULL REFERENCES contributions (id) ON DELETE CASCADE
);

CREATE TABLE notifications_updates (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    update_id INT NOT NULL REFERENCES campaign_updates (id) ON DELETE CASCADE
);

CREATE TABLE notifications_reports (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    report_id INT NOT NULL REFERENCES reports (id) ON DELETE CASCADE
);

CREATE TABLE notifications_manager_requests (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE,
    requester_id INT NOT NULL REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE notifications_manager_changes (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE
);

CREATE TABLE notifications_campaign_deletions (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE
);

CREATE TABLE notifications_bans (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    is_banned BOOLEAN NOT NULL
);

CREATE TABLE notifications_campaign_status (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE,
    new_status TEXT NOT NULL
);

CREATE TABLE notifications_manager_responses (
    notification_id INT PRIMARY KEY REFERENCES notifications (id) ON DELETE CASCADE,
    campaign_id INT NOT NULL REFERENCES campaigns (id) ON DELETE CASCADE,
    is_accepted BOOLEAN NOT NULL
);

CREATE TABLE password_reset_tokens (
    email TEXT PRIMARY KEY,
    token TEXT NOT NULL,
    created_at TIMESTAMP
);

--
-- Triggers and UFDs.
--
-- update_campaign_raised_amount trigger/function pair
CREATE OR REPLACE FUNCTION update_campaign_raised_amount() RETURNS TRIGGER AS $BODY$
BEGIN
  UPDATE campaigns
  SET raised_amount = raised_amount + NEW.amount,
      updated_at = NOW()
  WHERE id = NEW.campaign_id;

  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_update_raised_amount
AFTER INSERT ON contributions FOR EACH ROW
EXECUTE FUNCTION update_campaign_raised_amount();

-- decrease_campaign_raised_amount trigger/function pair
CREATE OR REPLACE FUNCTION decrease_campaign_raised_amount() RETURNS TRIGGER AS $BODY$
DECLARE
  contrib RECORD;
BEGIN
  SELECT * INTO contrib FROM contributions WHERE id = NEW.contribution_id;

  IF FOUND AND contrib.campaign_id IS NOT NULL THEN
    UPDATE campaigns
    SET raised_amount = GREATEST(0, raised_amount - contrib.amount),
        updated_at = NOW()
    WHERE id = contrib.campaign_id;
  END IF;

  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_decrease_raised_amount
AFTER INSERT ON refunds FOR EACH ROW
EXECUTE FUNCTION decrease_campaign_raised_amount();

-- complete_campaign_if_goal_met trigger/function pair
CREATE OR REPLACE FUNCTION complete_campaign_if_goal_met() RETURNS TRIGGER AS $BODY$
DECLARE
  notif_id INT;
BEGIN
  -- Check if raised_amount just changed and now meets/exceeds goal
  IF NEW.raised_amount >= NEW.goal_amount AND 
     OLD.raised_amount < NEW.goal_amount AND
     NEW.status = 'active' THEN
    
    -- Update status directly on NEW row
    NEW.status := 'completed';
    NEW.updated_at := NOW();

    -- Create notification
    INSERT INTO notifications (user_id, message)
    VALUES (NEW.creator_id, 'Your campaign has reached its goal and is now completed!');
  END IF;

  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

-- Change to BEFORE UPDATE trigger
DROP TRIGGER IF EXISTS trg_auto_complete_campaign ON campaigns;

CREATE TRIGGER trg_auto_complete_campaign
BEFORE UPDATE OF raised_amount ON campaigns FOR EACH ROW
EXECUTE FUNCTION complete_campaign_if_goal_met();

-- cancel_campaign_if_expired trigger/function pair
CREATE OR REPLACE FUNCTION cancel_campaign_if_expired () RETURNS TRIGGER AS $BODY$
BEGIN
  IF NEW.deadline < CURRENT_DATE AND NEW.status = 'active' THEN
    NEW.status := 'canceled';
  END IF;
  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_cancel_expired_campaign BEFORE
UPDATE ON campaigns FOR EACH ROW
EXECUTE FUNCTION cancel_campaign_if_expired();

-- notify_campaign_managers_on_comment trigger/function pair
CREATE OR REPLACE FUNCTION notify_campaign_managers_on_comment()
RETURNS TRIGGER AS $BODY$
DECLARE
  campaign_title TEXT;
BEGIN
  SELECT title INTO campaign_title
  FROM campaigns
  WHERE id = NEW.campaign_id;

  WITH inserted AS (
    INSERT INTO notifications (user_id, message)
    SELECT
      cm.user_id,
      format('New comment on campaign "%s".', COALESCE(campaign_title, ''))
    FROM campaign_managers cm
    JOIN campaigns c ON c.id = NEW.campaign_id
    WHERE cm.campaign_id = NEW.campaign_id
    RETURNING id
  )
  INSERT INTO notifications_comments (notification_id, comment_id)
  SELECT id, NEW.id
  FROM inserted;

  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_on_comment
AFTER INSERT ON comments FOR EACH ROW
EXECUTE FUNCTION notify_campaign_managers_on_comment();

-- anonymize_deleted_user trigger/function pair
CREATE
OR REPLACE FUNCTION anonymize_deleted_user() RETURNS TRIGGER AS $BODY$
BEGIN
  IF NEW.is_deleted = TRUE AND OLD.is_deleted = FALSE THEN
    NEW.name := 'Deleted User';
    NEW.username := 'deleted_' || NEW.id;
    NEW.email := 'deleted_' || NEW.id || '@deleted.local';
  END IF;
  RETURN NEW;
END
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_anonymize_deleted_user BEFORE
UPDATE ON users FOR EACH ROW
EXECUTE FUNCTION anonymize_deleted_user();

-- prevent_campaign_change_if_contributed trigger/function pair
CREATE OR REPLACE FUNCTION prevent_campaign_change_if_contributed()
RETURNS TRIGGER AS $BODY$
BEGIN
  IF COALESCE(OLD.raised_amount, 0) > 0 AND TG_OP = 'UPDATE' THEN
    IF (NEW.goal_amount IS DISTINCT FROM OLD.goal_amount)
       OR (NEW.deadline IS DISTINCT FROM OLD.deadline) THEN
      RAISE EXCEPTION 'Cannot change goal_amount or deadline: campaign already has contributions';
    END IF;

    IF (OLD.is_deleted = FALSE AND NEW.is_deleted = TRUE) THEN
      RAISE EXCEPTION 'Cannot delete campaign: campaign already has contributions';
    END IF;
  END IF;

  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_prevent_edit_after_contribution
BEFORE UPDATE OF goal_amount, deadline, is_deleted ON campaigns
FOR EACH ROW
EXECUTE FUNCTION prevent_campaign_change_if_contributed();

-- check_contribution_limit trigger/function pair
CREATE OR REPLACE FUNCTION check_contribution_limit()
RETURNS TRIGGER AS $BODY$
DECLARE
    goal NUMERIC(12,2);
    raised NUMERIC(12,2);
    remaining NUMERIC(12,2);
BEGIN
    SELECT goal_amount, raised_amount
    INTO goal, raised
    FROM campaigns
    WHERE id = NEW.campaign_id;

    remaining := goal - raised;

    IF NEW.amount > remaining THEN
        RAISE EXCEPTION 'Contribution cannot be accepted. The value exceeds remaining goal amount';
    END IF;

    RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_check_contribution_limit
BEFORE INSERT ON contributions
FOR EACH ROW
EXECUTE FUNCTION check_contribution_limit();

-- prevent_self_contribution trigger/function pair
CREATE OR REPLACE FUNCTION prevent_self_contribution()
RETURNS TRIGGER AS $BODY$
DECLARE
    is_manager BOOLEAN;
BEGIN
    SELECT EXISTS (
        SELECT 1
        FROM campaign_managers
        WHERE campaign_id = NEW.campaign_id
          AND user_id = NEW.user_id
    ) INTO is_manager;

    IF NEW.user_id IS NOT NULL AND is_manager THEN
        RAISE EXCEPTION
            'Campaigns cannot receive financial contributions from their managers.';
    END IF;

    RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_prevent_self_contribution
BEFORE INSERT ON contributions FOR EACH ROW
EXECUTE FUNCTION prevent_self_contribution();

-- check_user_can_be_deleted trigger/function pair
CREATE OR REPLACE FUNCTION check_user_can_be_deleted()
RETURNS TRIGGER AS $$
BEGIN
  IF EXISTS (
    SELECT 1 FROM campaigns
    WHERE creator_id = NEW.id AND status = 'active'
  ) THEN
    RAISE EXCEPTION 'Cannot delete user with active campaigns.';
  END IF;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_check_user_can_be_deleted
BEFORE UPDATE OF is_deleted ON users
FOR EACH ROW
WHEN (OLD.is_deleted = FALSE AND NEW.is_deleted = TRUE)
EXECUTE FUNCTION check_user_can_be_deleted();

-- turn_contributions_invalid trigger/function pair
CREATE OR REPLACE FUNCTION turn_contributions_invalid()
RETURNS TRIGGER AS $BODY$
BEGIN
  IF (OLD.status IS DISTINCT FROM NEW.status AND NEW.status = 'suspended') THEN
    UPDATE contributions
      SET is_invalid = TRUE
    WHERE campaign_id = NEW.id;
  END IF;
  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_invalidate_contributions
AFTER UPDATE OF status ON campaigns
FOR EACH ROW
WHEN (NEW.status = 'suspended')
EXECUTE FUNCTION turn_contributions_invalid();

-- update_comment_time trigger/function pair
CREATE OR REPLACE FUNCTION update_comment_time()
RETURNS TRIGGER AS $BODY$
BEGIN
   NEW.updated_at := NOW();
   RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_update_comments
BEFORE UPDATE OF content ON comments
FOR EACH ROW
EXECUTE FUNCTION update_comment_time();

--
-- Indexes.
--
CREATE INDEX idx_campaign_creator ON campaigns USING btree (creator_id);
CLUSTER campaigns USING idx_campaign_creator;

CREATE INDEX idx_contribution_campaign ON contributions USING btree (campaign_id);

CREATE INDEX idx_notifications_user_read
ON notifications USING btree (user_id, is_read);


-- Add column for search vectors
ALTER TABLE campaigns
ADD COLUMN search_vectors TSVECTOR;
 
-- Maintain search vectors automatically
CREATE FUNCTION campaigns_search_update() RETURNS TRIGGER AS $$
BEGIN
  NEW.search_vectors := 
    setweight(to_tsvector('english', coalesce(NEW.title, '')), 'A') || 
    setweight(to_tsvector('english', coalesce(NEW.description, '')), 'B');
  RETURN NEW;
END $$ LANGUAGE plpgsql;

CREATE TRIGGER trg_campaigns_search_update
BEFORE INSERT OR UPDATE ON campaigns
FOR EACH ROW
EXECUTE PROCEDURE campaigns_search_update();

-- Create GIN index for fast full-text search
CREATE INDEX idx_campaigns_search ON campaigns USING GIN (search_vectors);


ALTER TABLE campaign_updates
ADD COLUMN search_vector TSVECTOR;

CREATE FUNCTION campaign_updates_search_update()RETURNS TRIGGER AS $$
BEGIN
  NEW.search_vector := to_tsvector('english', coalesce(NEW.message, ''));
  RETURN NEW;
END $$ LANGUAGE plpgsql;

CREATE TRIGGER trg_campaign_updates_search_update
BEFORE INSERT OR UPDATE ON campaign_updates
FOR EACH ROW
EXECUTE PROCEDURE campaign_updates_search_update();

CREATE INDEX idx_campaign_updates_search
ON campaign_updates USING GIN (search_vector);

--
-- Insert values.
--

SET search_path TO lbaw2515;

--
-- POPULATE / SEED DATA
--

-- 1. MEDIA
-- We need a pool of images for profiles and campaigns.
INSERT INTO media (is_video, relative_path) VALUES
    -- User Profiles (IDs 1-15)
    (FALSE, '/uploads_profile_media/default.png'), (FALSE, '/uploads_profile_media/admin.png'),
    (FALSE, '/uploads_profile_media/alice.jpg'), (FALSE, '/uploads_profile_media/bob.jpg'),
    (FALSE, '/uploads_profile_media/charlie.jpg'), (FALSE, '/uploads_profile_media/diana.jpg'),
    (FALSE, '/uploads_profile_media/evan.jpg'), (FALSE, '/uploads_profile_media/fiona.jpg'),
    (FALSE, '/uploads_profile_media/george.jpg'), (FALSE, '/uploads_profile_media/hannah.jpg'),
    (FALSE, '/uploads_profile_media/ian.jpg'), (FALSE, '/uploads_profile_media/julia.jpg'),
    (FALSE, '/uploads_profile_media/kevin.jpg'), (FALSE, '/uploads_profile_media/liam.jpg'),
    (FALSE, '/uploads_profile_media/victor.jpg'),
    -- Campaign Media (IDs 16-35)
    (FALSE, '/uploads_campaign_media/ecophone.webp'), (TRUE, '/uploads_campaign_media/ecophone_demo.mp4'),
    (FALSE, '/uploads_campaign_media/garden.jpg'), (FALSE, '/uploads_campaign_media/garden_plan.jpg'),
    (FALSE, '/uploads_campaign_media/album.jpg'), (FALSE, '/uploads_campaign_media/scam.jpg'),
    (FALSE, '/uploads_campaign_media/medical.jpg'), (FALSE, '/uploads_campaign_media/game.jpg'),
    (TRUE, '/uploads_campaign_media/game_trailer.mp4'), (FALSE, '/uploads_campaign_media/school.jpg'),
    (FALSE, '/uploads_campaign_media/solar_watch.jpg'), (FALSE, '/uploads_campaign_media/documentary.jpg'),
    (FALSE, '/uploads_campaign_media/marathon.jpg'), (FALSE, '/uploads_campaign_media/theater.jpg'),
    (FALSE, '/uploads_campaign_media/foodtruck.jpg'), (FALSE, '/uploads_campaign_media/sculpture.jpg'),
    (FALSE, '/uploads_campaign_media/vr_headset.jpg'), (FALSE, '/uploads_campaign_media/cat_shelter.jpg'),
    (FALSE, '/uploads_campaign_media/book.jpg'), (FALSE, '/uploads_campaign_media/robot.jpg');

-- 2. USERS
INSERT INTO users (name, username, email, hashed_password, profile_picture, is_admin, is_banned) VALUES
    ('System Admin', 'admin', 'admin@fundly.local', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 2, TRUE, FALSE), -- 1
    ('Alice Creator', 'alice_c', 'alice@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 3, FALSE, FALSE), -- 2
    ('Bob Builder', 'bob_b', 'bob@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 4, FALSE, FALSE), -- 3
    ('Charlie Chef', 'chef_charlie', 'charlie@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 5, FALSE, FALSE), -- 4
    ('Diana Doc', 'dr_diana', 'diana@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 6, FALSE, FALSE), -- 5
    ('Evan Artist', 'evan_art', 'evan@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 7, FALSE, FALSE), -- 6
    ('Fiona Farmer', 'fiona_f', 'fiona@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 8, FALSE, FALSE), -- 7
    ('George Gamer', 'george_g', 'george@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 9, FALSE, FALSE), -- 8
    ('Hannah Helper', 'hannah_h', 'hannah@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 10, FALSE, FALSE),-- 9
    ('Ian Investor', 'ian_i', 'ian@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 11, FALSE, FALSE),-- 10
    ('Julia Journo', 'julia_j', 'julia@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 12, FALSE, FALSE),-- 11
    ('Kevin Kid', 'kevin_k', 'kevin@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 13, FALSE, FALSE),-- 12
    ('Liam Lawyer', 'liam_l', 'liam@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 14, FALSE, FALSE),-- 13
    ('Maria Music', 'maria_m', 'maria@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 1, FALSE, FALSE), -- 14
    ('Victor Villain', 'vic_scam', 'victor@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 15, FALSE, TRUE); -- 15

-- 3. CATEGORIES
INSERT INTO categories (name) VALUES
    ('Technology'), ('Community'), ('Art & Creative'), ('Games'), 
    ('Medical & Emergency'), ('Education'), ('Environment'), ('Music');

-- 4. CAMPAIGNS
-- Note: raised_amount defaults to 0. It will be auto-calculated by triggers when we add contributions.
INSERT INTO campaigns (creator_id, category_id, title, description, goal_amount, deadline, status, created_at) VALUES
    -- 1. Active Tech (Alice)
    (2, 1, 'The EcoPhone 2025', 'Sustainable smartphone made from recycled plastic.', 50000.00, NOW() + INTERVAL '30 days', 'active', NOW() - INTERVAL '5 days'),
    -- 2. Active Community (Bob) - Will be completed by contributions
    (3, 2, 'Downtown Community Garden', 'Green space for the city.', 5000.00, NOW() + INTERVAL '10 days', 'active', NOW() - INTERVAL '10 days'),
    -- 3. Canceled Music (Maria)
    (14, 8, 'My Debut Jazz Album', 'Recording my first studio album.', 8000.00, NOW() - INTERVAL '1 day', 'canceled', NOW() - INTERVAL '30 days'),
    -- 4. Suspended/Scam (Victor)
    (15, 1, 'Quantum Energy Generator', 'Infinite free energy for your home.', 100000.00, NOW() + INTERVAL '60 days', 'suspended', NOW() - INTERVAL '2 days'),
    -- 5. Active Medical (Diana)
    (5, 5, 'Surgery for Rex the Dog', 'Emergency vet bills for our mascot.', 2500.00, NOW() + INTERVAL '5 days', 'active', NOW() - INTERVAL '1 day'),
    -- 6. Active Game (George)
    (8, 4, 'Pixel Knights RPG', 'A retro style RPG with modern mechanics.', 15000.00, NOW() + INTERVAL '45 days', 'active', NOW() - INTERVAL '15 days'),
    -- 7. Active Education (Hannah)
    (9, 6, 'Books for Lincoln High', 'Replacing library books destroyed by flood.', 3000.00, NOW() + INTERVAL '20 days', 'active', NOW() - INTERVAL '8 days'),
    -- 8. Active Tech (Evan)
    (6, 1, 'Solar Powered Smartwatch', 'Never charge your watch again.', 20000.00, NOW() + INTERVAL '40 days', 'active', NOW() - INTERVAL '12 days'),
    -- 9. Completed Film (Julia) - Will be completed by contributions
    (11, 3, 'The Last Glacier', 'A documentary about climate change.', 12000.00, NOW() + INTERVAL '15 days', 'active', NOW() - INTERVAL '20 days'),
    -- 10. Active Sport (Kevin)
    (12, 2, 'City Marathon Sponsor', 'Funding water stations for the marathon.', 1000.00, NOW() + INTERVAL '5 days', 'active', NOW() - INTERVAL '3 days'),
    -- 11. Canceled Theater (Diana)
    (5, 3, 'Community Theater: Hamlet', 'Production costs for summer play.', 5000.00, NOW() - INTERVAL '5 days', 'canceled', NOW() - INTERVAL '40 days'),
    -- 12. Active Food (Charlie)
    (4, 2, 'Organic Food Truck', 'Bringing healthy food to the business district.', 35000.00, NOW() + INTERVAL '50 days', 'active', NOW() - INTERVAL '5 days'),
    -- 13. Active Art (Evan)
    (6, 3, 'Giant Metal Sculpture', 'Art for the central park.', 40000.00, NOW() + INTERVAL '90 days', 'active', NOW() - INTERVAL '1 day'),
    -- 14. Active VR (Alice)
    (2, 1, 'VR Headset for Schools', 'Affordable VR for education.', 10000.00, NOW() + INTERVAL '25 days', 'active', NOW() - INTERVAL '10 days'),
    -- 15. Active Animal (Fiona)
    (7, 7, 'Winter Cat Shelter', 'Building insulated homes for stray cats.', 1500.00, NOW() + INTERVAL '10 days', 'active', NOW() - INTERVAL '4 days');

-- 5. CAMPAIGN MEDIA
-- Constraint: Every campaign must have at least one media item.
INSERT INTO campaign_media (campaign_id, media_id, display_order) VALUES
    (1, 16, 0), (1, 17, 1), -- EcoPhone
    (2, 18, 0), (2, 19, 1), -- Garden
    (3, 20, 0),             -- Album
    (4, 21, 0),             -- Scam
    (5, 22, 0),             -- Medical
    (6, 23, 0), (6, 24, 1), -- Game
    (7, 25, 0),             -- School
    (8, 26, 0),             -- Watch
    (9, 27, 0),             -- Documentary
    (10, 28, 0),            -- Marathon
    (11, 29, 0),            -- Theater
    (12, 30, 0),            -- Food Truck
    (13, 31, 0),            -- Sculpture
    (14, 32, 0),            -- VR
    (15, 33, 0);            -- Cat Shelter

-- 6. CAMPAIGN MANAGERS
INSERT INTO campaign_managers (campaign_id, user_id, is_creator) VALUES
    (1, 2, TRUE), (1, 3, FALSE), -- Alice & Bob (EcoPhone)
    (2, 3, TRUE),                -- Bob (Garden)
    (3, 14, TRUE),               -- Maria (Album)
    (4, 15, TRUE),               -- Victor (Scam)
    (5, 5, TRUE),                -- Diana (Medical)
    (6, 8, TRUE), (6, 9, FALSE), -- George & Hannah (Game)
    (7, 9, TRUE),                -- Hannah (School)
    (8, 6, TRUE),                -- Evan (Watch)
    (9, 11, TRUE),               -- Julia (Docu)
    (10, 12, TRUE),              -- Kevin (Marathon)
    (11, 5, TRUE),               -- Diana (Theater)
    (12, 4, TRUE),               -- Charlie (Food Truck)
    (13, 6, TRUE),               -- Evan (Sculpture)
    (14, 2, TRUE),               -- Alice (VR)
    (15, 7, TRUE);               -- Fiona (Cats)

-- 7. CAMPAIGN UPDATES
INSERT INTO campaign_updates (campaign_id, manager_id, message, created_at) VALUES
    (1, 1, 'First prototype is printed!', NOW() - INTERVAL '3 days'),
    (2, 3, 'City permit approved.', NOW() - INTERVAL '8 days'),
    (4, 5, 'Guaranteed 200% returns!', NOW() - INTERVAL '1 day'),
    (6, 7, 'New character art revealed.', NOW() - INTERVAL '10 days'),
    (9, 11, 'Filming in Iceland completed.', NOW() - INTERVAL '5 days');

-- 8. CONTRIBUTIONS
-- These inserts will fire 'trg_update_raised_amount' and 'complete_campaign_if_goal_met'.
INSERT INTO contributions (campaign_id, user_id, amount, is_anonymous) VALUES
    -- EcoPhone (Active)
    (1, 10, 500.00, FALSE), (1, 11, 1200.00, FALSE), (1, 13, 50.00, TRUE),
    
    -- Garden (Goal 5000) - Let's COMPLETE this one
    (2, 10, 1000.00, FALSE), (2, 13, 4000.00, FALSE), -- This triggers completion status
    
    -- Medical (Rex the Dog)
    (5, 2, 50.00, FALSE), (5, 3, 50.00, FALSE), (5, 4, 100.00, FALSE),
    (5, 6, 20.00, TRUE), (5, 8, 200.00, FALSE),
    
    -- Game (Pixel Knights)
    (6, 10, 5000.00, FALSE), (6, 12, 25.00, TRUE),
    
    -- Documentary (Goal 12000) - Let's COMPLETE this one too
    (9, 10, 10000.00, FALSE), (9, 13, 2000.00, FALSE), -- This triggers completion status
    
    -- Marathon
    (10, 2, 100.00, FALSE),
    
    -- Food Truck
    (12, 11, 1500.00, FALSE),
    
    -- Cat Shelter
    (15, 12, 20.00, TRUE), (15, 14, 50.00, FALSE);

-- 9. REFUNDS
    INSERT INTO contributions (campaign_id, user_id, amount) VALUES (3, 10, 500.00); -- Late donation to canceled campaign
    INSERT INTO refunds (refund_amount, user_id, contribution_id) VALUES (500.00, 10, currval('contributions_id_seq'));

-- 10. COMMENTS
INSERT INTO comments (campaign_id, user_id, content) VALUES
    (1, 10, 'Can we see the battery specs?'),
    (1, 2, 'Posting them in the next update!'),
    (2, 4, 'Will there be tomatoes?'),
    (4, 13, 'This looks like a ponzi scheme...'),
    (5, 8, 'Get well soon Rex!'),
    (6, 2, 'Love the art style.'),
    (12, 10, 'Do you offer vegan options?'),
    (15, 11, 'Sending love to the kitties.');

-- 11. FOLLOWS & FAVORITES
INSERT INTO follows (user_id, campaign_id) VALUES
    (10, 1), (10, 6), (10, 12), -- Ian follows Tech, Game, Food
    (13, 1), (13, 9),           -- Liam follows Tech, Docu
    (2, 15),                    -- Alice follows Cats
    (3, 1);                     -- Bob follows EcoPhone

INSERT INTO favorites (user_id, campaign_id) VALUES
    (10, 1), (10, 6),
    (2, 15),
    (13, 9);

-- 12. REPORTS
INSERT INTO reports (reporter_id, reported_campaign_id, reported_comment_id, reason, status) VALUES
    -- Report the Scam
    (13, 4, NULL, 'Unrealistic financial promises, likely fraud.', 'reviewed'),
    (10, 4, NULL, 'Same here, looks fake.', 'pending'),
    -- Report a rude comment (Simulated)
    (2, NULL, 4, 'User is making accusations without proof.', 'dismissed');