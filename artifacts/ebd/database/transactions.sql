START TRANSACTION;

SET TRANSACTION ISOLATION LEVEL REPEATABLE READ;

-- Insert new campaign
INSERT INTO campaigns (creator_id, category_id, title, description, goal_amount, deadline)
 VALUES ($creator_id, $category_id, $title, $description, $goal_amount, $deadline);

-- Assign creator as campaign manager
INSERT INTO campaign_managers (campaign_id, user_id, is_creator)
 VALUES (currval('campaigns_id_seq'), $creator_id, TRUE);

COMMIT;


START TRANSACTION;

SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;

-- Insert contribution
INSERT INTO contributions (campaign_id, user_id, amount)
 VALUES ($campaign_id, $user_id, $amount);

COMMIT;


START TRANSACTION;

SET TRANSACTION ISOLATION LEVEL REPEATABLE READ;

-- Insert refund record (include contribution_id)
INSERT INTO refunds (refund_amount, user_id, contribution_id)
 VALUES ($refund_amount, $user_id, $contribution_id);
 
UPDATE campaigns
SET status = 'active'
WHERE id = $campaign_id 
  AND raised_amount < goal_amount
  AND status = 'completed';

COMMIT;


START TRANSACTION;

SET TRANSACTION ISOLATION LEVEL READ COMMITTED;

-- Insert new comment
INSERT INTO comments (campaign_id, user_id, content)
 VALUES ($campaign_id, $user_id, $content);

-- Create notification for campaign creator
INSERT INTO notifications (user_id, message)
 VALUES ($creator_id, $message);

INSERT INTO notifications_comments (notification_id, comment_id)
 VALUES (currval('notifications_id_seq'), currval('comments_id_seq'));

COMMIT;



START TRANSACTION;

SET TRANSACTION ISOLATION LEVEL SERIALIZABLE READ ONLY;

-- Get campaign information
SELECT title, goal_amount, raised_amount, deadline, status
FROM campaigns
WHERE id = $campaign_id;

-- Get summary of contributions
SELECT COUNT(*) AS total_contributions, SUM(amount) AS total_amount
FROM contributions
WHERE campaign_id = $campaign_id;

-- Get latest campaign updates
SELECT message, created_at
FROM campaign_updates
WHERE campaign_id = $campaign_id
ORDER BY created_at DESC
LIMIT 5;

COMMIT;


BEGIN TRANSACTION;
SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;

UPDATE users
SET is_deleted = TRUE
WHERE id = $user_id;

UPDATE comments
SET user_id = NULL
WHERE user_id = $user_id;

UPDATE contributions
SET user_id = NULL
WHERE user_id = $user_id;

UPDATE campaign_managers
SET user_id = NULL, is_creator = FALSE
WHERE user_id = $user_id;

UPDATE campaign_updates
SET manager_id = NULL
WHERE manager_id IN (
  SELECT id FROM campaign_managers WHERE user_id IS NULL
);

COMMIT;