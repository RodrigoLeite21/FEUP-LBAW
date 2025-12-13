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

-- notify_campaign_managers_on_contribution trigger/function pair
CREATE OR REPLACE FUNCTION notify_campaign_managers_on_contribution()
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
      format('"%s" received a new contribution!', COALESCE(campaign_title, 'Campaign'))
    FROM campaign_managers cm
    WHERE cm.campaign_id = NEW.campaign_id
    RETURNING id
  )
  INSERT INTO notifications_contributions (notification_id, contribution_id)
  SELECT id, NEW.id
  FROM inserted;

  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_on_contribution
AFTER INSERT ON contributions FOR EACH ROW
EXECUTE FUNCTION notify_campaign_managers_on_contribution();

-- notify_admins_on_report trigger/function pair
CREATE OR REPLACE FUNCTION notify_admins_on_report() RETURNS TRIGGER AS $BODY$
BEGIN
  WITH inserted AS (
    INSERT INTO notifications (user_id, message)
    SELECT id, 'A new report has been filed and requires review.'
    FROM users
    WHERE is_admin = TRUE
    RETURNING id
  )
  INSERT INTO notifications_reports (notification_id, report_id)
  SELECT id, NEW.id
  FROM inserted;

  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_admin_on_report
AFTER INSERT ON reports FOR EACH ROW
EXECUTE FUNCTION notify_admins_on_report();

-- notify_reporter_on_status_change trigger/function pair
CREATE OR REPLACE FUNCTION notify_reporter_on_status_change() RETURNS TRIGGER AS $BODY$
DECLARE
  msg TEXT;
  notif_id INT;
BEGIN
  IF OLD.status <> NEW.status THEN
    msg := 'Your report status has been updated to ' || NEW.status;
    INSERT INTO notifications (user_id, message)
    VALUES (OLD.reporter_id, msg)
    RETURNING id INTO notif_id;

    INSERT INTO notifications_reports (notification_id, report_id)
    VALUES (notif_id, NEW.id);
  END IF;
  RETURN NEW;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_reporter_status_change
AFTER UPDATE ON reports FOR EACH ROW
EXECUTE FUNCTION notify_reporter_on_status_change();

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
  IF EXISTS (SELECT 1 FROM contributions WHERE campaign_id = OLD.id) THEN
    IF TG_OP = 'UPDATE' AND (
         (NEW.goal_amount IS DISTINCT FROM OLD.goal_amount)
      OR (NEW.deadline IS DISTINCT FROM OLD.deadline)
    ) THEN
      RAISE EXCEPTION 'Cannot change goal_amount or deadline: campaign already has contributions';
    ELSIF TG_OP = 'DELETE' THEN
      RAISE EXCEPTION 'Cannot delete campaign: campaign already has contributions';
    END IF;
  END IF;

  -- Simplified return
  IF TG_OP = 'DELETE' THEN
    RETURN OLD;
  ELSE
    RETURN NEW;
  END IF;
END;
$BODY$ LANGUAGE plpgsql;

CREATE TRIGGER trg_prevent_edit_after_contribution
BEFORE UPDATE ON campaigns
FOR EACH ROW
EXECUTE FUNCTION prevent_campaign_change_if_contributed();

CREATE TRIGGER trg_prevent_delete_after_contribution
BEFORE DELETE ON campaigns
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

INSERT INTO media (is_video, relative_path)
VALUES
(false, 'uploads/profile1.jpg'),
(false, 'uploads/profile2.jpg'),
(true, 'uploads/campaign1.mp4'),
(false, 'uploads/campaign2.jpg'),
(false, 'uploads/update1.jpg');

INSERT INTO users (name, username, email, hashed_password, profile_picture, is_admin)
VALUES
('Admin User', 'admin', 'admin@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', NULL, TRUE),
('Alice Santos', 'alice', 'alice@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 1, FALSE),
('Bruno Costa', 'bruno', 'bruno@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', 2, FALSE),
('Carla Ribeiro', 'carla', 'carla@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', NULL, FALSE),
('David Lima', 'david', 'david@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', NULL, FALSE),
('Eva Torres', 'eva', 'eva@example.com', '$2y$12$wPsrl2bhNLDKqoA2hKd71u0DrQB3LA2LmDAwr9J/cDz5/E/mpG3h6', NULL, FALSE);

INSERT INTO categories (name)
VALUES
('Education'),
('Technology'),
('Environment');

INSERT INTO campaigns (creator_id, category_id, title, description, goal_amount, deadline)
VALUES
(2, 1, 'Support Children Education', 'Campaign to buy school supplies for underprivileged children.', 5000, '2026-01-31'),
(3, 2, 'Smart Home Sensor', 'Creating an intelligent sensor for home automation.', 10000, '2026-01-12'),
(4, 3, 'Plant 1000 Trees', 'Reforestation of areas affected by wildfires.', 8000, '2026-01-28'),
(5, 2, 'Educational Robot', 'Develop a robot that teaches programming to children.', 12000, '2026-01-31'),
(6, 3, 'Beach Cleanup', 'Volunteer project to collect trash from beaches.', 3000, '2026-02-01');

INSERT INTO campaign_managers (campaign_id, user_id, is_creator)
VALUES
(1, 2, TRUE),
(2, 3, TRUE),
(3, 4, TRUE),
(4, 5, TRUE),
(5, 6, TRUE),
(1, 3, FALSE),
(3, 5, FALSE),
(5, 2, FALSE);

INSERT INTO campaign_media (campaign_id, media_id, display_order)
VALUES
(1, 3, 1),
(2, 4, 1),
(3, 5, 1);

INSERT INTO contributions (campaign_id, user_id, amount, is_anonymous)
VALUES
(1, 6, 20.00, FALSE),
(1, 4, 10.00, TRUE),
(2, 5, 50.00, FALSE),
(3, 3, 100.00, FALSE),
(4, 2, 25.00, FALSE);

INSERT INTO refunds (refund_amount, user_id, contribution_id)
VALUES
(15.00, 3, 4),
(25.00, 4, 5);

INSERT INTO comments (campaign_id, user_id, content, created_at, updated_at)
VALUES
(1, 3, 'Excellent initiative!', '2025-10-01 12:00:00', NULL),
(3, 6, 'Cannot wait to help with this cause.', '2025-10-03 12:04:08', '2025-10-04 17:06:07'),
(2, 5, 'Very interesting project!','2025-10-08 09:00:00', NULL);

INSERT INTO follows (user_id, campaign_id)
VALUES
(3, 1),
(4, 3);

INSERT INTO favorites (user_id, campaign_id)
VALUES
(2, 2),
(6, 1);

INSERT INTO reports (reporter_id, reported_campaign_id, reported_comment_id, reason)
VALUES
(4, 2, NULL, 'Misleading content');
