import { Button } from '@wordpress/components';
import { __, _n, sprintf } from '@wordpress/i18n';
import { check } from '@wordpress/icons';

import { clearNotificationsDrawer } from '../../../utils';

/**
 * The `NoticeAreaSectionHeader` props type.
 */
type Props = {
	isMain: boolean;
	unreadCount: number;
	context: string;
};

/**
 * The section header for the notices section drawer.
 *
 * @param props
 * @param props.isMain
 * @param props.unreadCount
 * @param props.context
 */
export default function NoticeAreaSectionHeader( {
	isMain,
	unreadCount,
	context,
}: Props ) {
	return isMain ? (
		<header>
			<h2>
				{ sprintf(
					/* translators: %d: number of unread notifications. */
					_n(
						'%d new notification',
						'%d new notifications',
						unreadCount,
						'wp-feature-notifications'
					),
					unreadCount
				) }
			</h2>
			<Button
				className="wp-notifications-action mark-as-read button-link"
				onClick={ () => clearNotificationsDrawer( context ) }
				icon={ check }
				isSmall={ true }
				text={ __( 'Mark all as read', 'wp-feature-notifications' ) }
			/>
		</header>
	) : (
		<header>
			<h2>{ __( 'Older notifications', 'wp-feature-notifications' ) }</h2>
		</header>
	);
}
