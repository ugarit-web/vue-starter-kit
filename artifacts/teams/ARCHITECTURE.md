# Teams — Architecture

- **Provider:** `Ugarit\Artifacts\Teams\Providers\TeamsServiceProvider`
- **Controllers:** `TeamController`, `TeamMemberController`, `TeamInvitationController`
- **Middleware:** `EnsureTeamMembership`, `SetTeamUrlDefaults`
- **Integration:** `Apps\Auth\Models\User` uses `Ugarit\Artifacts\Teams\Concerns\HasTeams`.

