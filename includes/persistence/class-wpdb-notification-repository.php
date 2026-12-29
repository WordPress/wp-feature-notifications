<?php

namespace WP\Notifications\Persistence;

use DateTimeInterface;
use WP\Notifications\Factory;
use WP\Notifications\Model;
use WP_Error;

/**
 * Database repository; some persistence queries are not implemented yet.
 */
class Wpdb_Notification_Repository extends Abstract_Notification_Repository {

	/**
	 * {@inheritDoc}
	 */
	public function find_by_id( int $message_id, int $user_id ): ?array {
		global $wpdb;

		$row = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT m.*, q.user_id, q.dismissed_at, q.displayed_at
				FROM {$wpdb->prefix}notifications_queue AS q
				INNER JOIN {$wpdb->prefix}notifications_messages AS m ON m.id = q.message_id
				WHERE q.message_id = %d AND q.user_id = %d
				LIMIT 1",
				$message_id,
				$user_id
			),
			ARRAY_A
		);

		if ( null === $row ) {
			return null;
		}

		$meta = json_decode( (string) $row['meta'], true );

		// Table columns win over the same keys in meta.
		$message = ( new Factory\Message() )->make(
			array_merge(
				is_array( $meta ) ? $meta : array(),
				array(
					'channel_title' => $row['channel_title'],
					'created_at'    => $row['created_at'],
					'expires_at'    => $row['expires_at'],
					'id'            => (int) $row['id'],
					'message'       => $row['message'],
					'severity'      => $row['severity'],
					'title'         => $row['title'],
				)
			)
		);

		$notification = ( new Factory\Notification() )->make(
			array(
				'channel_name' => $row['channel_name'],
				'message_id'   => (int) $row['id'],
				'user_id'      => (int) $row['user_id'],
				'created_at'   => $row['created_at'],
				'dismissed_at' => $row['dismissed_at'],
				'displayed_at' => $row['displayed_at'],
				'expires_at'   => $row['expires_at'],
			)
		);

		return array(
			'notification' => $notification,
			'message'      => $message,
		);
	}

	/**
	 * {@inheritDoc}
	 */
	public function find_by_user( int $user_id, array $args = array() ): array {
		// TODO: Implement query.
		return array();
	}

	/**
	 * {@inheritDoc}
	 */
	public function count_by_user( int $user_id, array $args = array() ): int {
		// TODO: Implement query.
		return 0;
	}

	/**
	 * {@inheritDoc}
	 */
	public function find_by_date_range(
		int $user_id,
		DateTimeInterface $start,
		DateTimeInterface $end,
		$order = Order::DESCENDING,
		$pagination = 10,
		$offset = 0
	): array {
		// TODO: Implement query.
		return array();
	}

	/**
	 * {@inheritDoc}
	 */
	public function add( Model\Message $message, string $channel_name, array $user_ids, string $context = 'adminbar' ) {
		// TODO: Implement query.
		return new WP_Error( 'not_implemented', __( 'Notification persistence is not implemented yet.', 'wp-feature-notifications' ) );
	}

	/**
	 * {@inheritDoc}
	 */
	public function dismiss( int $message_id, int $user_id ): bool {
		// TODO: Implement query.
		return false;
	}

	/**
	 * {@inheritDoc}
	 */
	public function mark_displayed( int $message_id, int $user_id ): bool {
		// TODO: Implement query.
		return false;
	}

	/**
	 * {@inheritDoc}
	 *
	 * Only the user's queue row is removed, the message itself can still
	 * belong to other users.
	 */
	public function remove( int $message_id, int $user_id ): bool {
		global $wpdb;

		$deleted = $wpdb->delete(
			$wpdb->prefix . 'notifications_queue',
			array(
				'message_id' => $message_id,
				'user_id'    => $user_id,
			),
			array( '%d', '%d' )
		);

		return ! empty( $deleted );
	}

	/**
	 * {@inheritDoc}
	 */
	public function purge_orphans(): int {
		// TODO: Implement query.
		return 0;
	}
}
